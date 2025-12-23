<?php

namespace App\Services;

use App\Http\Controllers\Admin\ReserveController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\OpeningHourArrayRequest;
use App\Http\Requests\OpeningHourRequest;
use App\Models\Branch;
use App\Models\ReservationHour;
use Exception;
use Illuminate\Support\Facades\DB;
use App\Models\OpeningHour;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PaginateRequest;
use Illuminate\Support\Facades\Redis;

class OpeningHourService
{
    public $openingHour;
    protected $filter = [
        'is_active',
        'day_of_week',
        'hours',
        'branch_id',
    ];

    /**
     * @throws Exception
     */
    public function list(Branch $branch)
    {
        try {

            //[$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests] = UtilsController::PaginateRequest($request);

            return OpeningHour::where('branch_id', $branch->id)->orderBy('id')->get();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function store(OpeningHourRequest $request): OpeningHour
    {
        try {
            DB::transaction(function () use ($request) {
                $data = $request->validated();
                $this->openingHour = OpeningHour::create($data);
            });
            return $this->openingHour;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }
    }

    public function storeArray(OpeningHourArrayRequest $request): array
    {
        try {
            DB::beginTransaction();

            $openingHours = [];
            $data = [];
            $i = 0;

            foreach ($request->all() as $key => $item) {
                $data[$i] = [
                    "is_active" => $item['is_active'],
                    "day_of_week" => $item['day_of_week'],
                    "hours" => json_encode($item['hours']),
                    "branch_id" => $item['branch_id'],
                ];
                $openingHours[] = OpeningHour::create($data[$i]);
                $i++;
            }
            //dd($data);

            // OpeningHourRequest

            DB::commit();
            return $openingHours;
        } catch (Exception $exception) {
            DB::rollBack();
            Log::error($exception->getMessage());
            throw new Exception($exception->getMessage(), 500);
        }
    }

    public function update(OpeningHourRequest $request, OpeningHour $schedule): OpeningHour
    {
        try {
            $validatedData = $request->validated();
            $openingHour = tap($schedule)->update($validatedData);

            $reserve = ReservationHour::where('opening_hour_id', $schedule->id)->get();
            if($reserve->count() > 0){
                // se le pasa scope_global porque no es un usuario específico
                Redis::publish('mobile_notification', json_encode(["event" => "update_opening_hours", "data" => [], "scope_global" => true]));
            }

            return $openingHour;
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


}
