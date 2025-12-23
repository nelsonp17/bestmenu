<?php

namespace App\Services;

use App\Http\Controllers\Admin\ReserveController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\ReservationHourArrayRequest;
use App\Http\Requests\ReservationHourRequest;
use App\Models\Branch;
use App\Models\OpeningHour;
use App\Models\ReservationHour;
use App\Models\SiteAdmin;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use Illuminate\Support\Facades\Redis;

class ReservationHourServices
{
    public $openingHour;
    protected $filter = [
        'is_active', // PARA REMOVER DE LA DB
        'day_of_week',
        'reservation_times',
        'max_diners',
        'expiration_time',
        'opening_hour_id',
    ];

    /**
     * @throws Exception
     */
    public function list(Branch $branch)
    {
        try {
            // Suponiendo que $branchId es el ID de la sucursal que deseas consultar
            return ReservationHour::whereHas('openingHour', function ($query) use ($branch) {
                $query->where('branch_id', $branch->id)->where('is_active', true);
            })->orderBy('id')->get();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(ReservationHourRequest $request)
    {
        try {
            $isExist = ReservationHour::where('opening_hour_id', $request->input('opening_hour_id'))->first();
            if(!empty($isExist)){
                throw new Exception("Ya esta registrado un dia para este horario", 422);
            }

            DB::transaction(function () use ($request) {
                $data = $request->validated();
                $this->openingHour = ReservationHour::create($data);
            });

            Redis::publish('mobile_notification', json_encode(["event" => "store_reservation_hours", "data" => ["opening_hour_id" => $request->input('opening_hour_id')], "scope_global" => true]));

            return $this->openingHour;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function storeArray(ReservationHourArrayRequest $request): array
    {
        try {
            DB::beginTransaction();

            $openingHours = [];
            foreach ($request->all() as $key => $item) {
                $data = [
                    "is_active" => $item['is_active'],
                    "day_of_week" => $item['day_of_week'],
                    "reservation_times" => json_encode($item['reservation_times']),
                    "expiration_time" => $item['expiration_time'],
                    "opening_hour_id" => $item['opening_hour_id'],
                ];
                $openingHours[] = ReservationHour::create($data);
            }

            DB::commit();
            return $openingHours;
        } catch (Exception $exception) {
            DB::rollBack();
            Log::error($exception->getMessage());
            throw new Exception($exception->getMessage(), 500);
        }
    }

    public bool $isValidateUpdate = true;

    public function setTimezone(String $branch_id){
        $site = SiteAdmin::where(['branch_id' => $branch_id])->first();
        $timezone = $site->config['timezone'];
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
        Log::info("Timezone set to: " . $timezone);
    }

    public function update(ReservationHourRequest $request, ReservationHour $schedule)
    {
        try {
            $this->setTimezone($request->branch_id);
            if($this->isValidateUpdate){
                $validatedData = $request->validated();
            }else{
                $validatedData = $request;
            }

            if (isset($validatedData['reservation_times'])) {
                $schedule->loadMissing('openingHour');
                $openingHour = $schedule->openingHour;

                if (!$openingHour->is_active) {
                    throw new Exception('No se puede establecer un horario de reserva para un día en que el local está cerrado.', 422);
                }

                $openingHoursRanges = $openingHour->hours;
                $reservationTimes = $validatedData['reservation_times'];
                $openingHoursRanges = (is_array($openingHoursRanges)) ? $openingHoursRanges : json_decode($openingHoursRanges, true);

                if (is_array($reservationTimes)) {
                    foreach ($reservationTimes as $reservationTime) {
                        if (!isset($reservationTime['time']['hours'])) {
                            continue;
                        }

                        $timeToCheck = Carbon::createFromTime(
                            $reservationTime['time']['hours'],
                            $reservationTime['time']['minutes'] ?? 0,
                            $reservationTime['time']['seconds'] ?? 0
                        );

                        $isWithinOpeningHours = false;
                        if (is_array($openingHoursRanges)) {
                            foreach ($openingHoursRanges as $openingRange) {
                                if (!isset($openingRange['start_time']['hours']) || !isset($openingRange['end_time']['hours'])) {
                                    continue;
                                }

                                $openingStart = Carbon::createFromTime(
                                    $openingRange['start_time']['hours'],
                                    $openingRange['start_time']['minutes'] ?? 0,
                                    $openingRange['start_time']['seconds'] ?? 0
                                );
                                $openingEnd = Carbon::createFromTime(
                                    $openingRange['end_time']['hours'],
                                    $openingRange['end_time']['minutes'] ?? 0,
                                    $openingRange['end_time']['seconds'] ?? 0
                                );

                                if ($timeToCheck->between($openingStart, $openingEnd)) {
                                    $isWithinOpeningHours = true;
                                    break;
                                }
                            }
                        }

                        if (!$isWithinOpeningHours) {
                            throw new Exception('El horario de reserva (' . $timeToCheck->format('H:i') . ') está fuera del horario de apertura.', 422);
                        }
                    }
                }
            }


            $update = tap($schedule)->update($validatedData);
            Redis::publish('mobile_notification', json_encode(["event" => "update_reservation_hours", "data" => ["branch_id" => $request->branch_id], "scope_global" => true]));
            return $update;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    public function updateDays(PaginateRequest $request)
    {
        try {
            $days = $request['days'];
            foreach ($days as $day) {
                try {
                    if(!empty($day['reservation_times'][0]['time'])){
                        $findDay = ReservationHour::find($day['id']);
                        tap($findDay)->update($day);
                    }
                }catch (\Exception $exception){
                    Log::info($exception->getMessage());
                    throw new Exception($exception->getMessage(), 422);
                }
            }
//            $data = (new ReserveController())->getAvailableDatesArray(new PaginateRequest(), $request->branch_id);
//            Redis::publish('mobile_notification', json_encode([
//                "event" => "get_dates", "data" => $data
//            ]));
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


}
