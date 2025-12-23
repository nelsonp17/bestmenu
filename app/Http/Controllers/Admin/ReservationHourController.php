<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ReservationHourArrayRequest;
use App\Http\Requests\ReservationHourRequest;
use App\Models\Branch;
use App\Models\OpeningHour;
use App\Services\OpeningHourService;
use Exception;
use App\Models\ReservationHour;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\ReservationHourResource;
use App\Services\ReservationHourServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReservationHourController extends AdminController
{

    public ReservationHourServices $service;
    public $reservation;

    public function __construct(ReservationHourServices $schedule_ser)
    {
        parent::__construct();
        $this->service = $schedule_ser;
    }

    public function index(PaginateRequest $request, Branch $branch)
    {
        try {
            return ReservationHourResource::collection($this->list($request, $branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function list(PaginateRequest $request, Branch $branch)
    {
        try {
            $this->reservation = $this->service->list($branch);
            if($this->reservation->count() === 0){
                return $this->week($branch);
            }

            // correccion del bug
            if ($this->reservation->count() > 7){
//                dd("es bug");
                foreach ($this->reservation as $item) {
                    $item->delete();
                }
                return $this->week($branch);
            }

            return $this->reservation;

        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return null;
        }
    }


    public function store_array(ReservationHourArrayRequest $request)
    {
        try {
            $this->reservation = $this->service->storeArray($request);
            return ReservationHourResource::collection($this->reservation);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function week(Branch $branch)
    {
        try {
            $week = [
                [
                    'day_of_week' => "monday",
                    "is_active" => false,
                    "reservation_times" => [],
                    "expiration_time" => null,
                ],
                [
                    'day_of_week' => "tuesday",
                    "is_active" => false,
                    "reservation_times" => [],
                    "expiration_time" => null,
                ],
                [
                    'day_of_week' => "wednesday",
                    "is_active" => false,
                    "reservation_times" => [],
                    "expiration_time" => null,
                ],
                [
                    'day_of_week' => "thursday",
                    "is_active" => false,
                    "reservation_times" => [],
                    "expiration_time" => null,
                ],
                [
                    'day_of_week' => "friday",
                    "is_active" => false,
                    "reservation_times" => [],
                    "expiration_time" => null,
                ],
                [
                    'day_of_week' => "saturday",
                    "is_active" => false,
                    "reservation_times" => [],
                    "expiration_time" => null,
                ],
                [
                    'day_of_week' => "sunday",
                    "is_active" => false,
                    "reservation_times" => [],
                    "expiration_time" => null,
                ],
            ];

            // consultar la semana del horario de apertura para saber si existen y obtener su id
            $opening_hours = OpeningHour::where('branch_id', $branch->id)->orderBy('id')->get();
            if($opening_hours->count() == 0){

                // no existen, debo insertarlo
                $controller = new OpeningHourController(new OpeningHourService());
                $controller->week($branch);
                $opening_hours = OpeningHour::where('branch_id', $branch->id)->orderBy('id')->get();
            }

            $openingHoursById = $opening_hours->keyBy('day_of_week');

            foreach ($week as &$day) {
                if (isset($openingHoursById[$day['day_of_week']])) {
                    $day['opening_hour_id'] = $openingHoursById[$day['day_of_week']]->id;
                }
            }

            $request = new ReservationHourArrayRequest($week);
            return $this->store_array($request);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(ReservationHourRequest $request)
    {
        try {
            return new ReservationHourResource($this->service->store($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
    public function updateDays(PaginateRequest $request)
    {
        try {
            $this->service->updateDays($request);
            return response()->json(['data' => true]);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(ReservationHourRequest $request, ReservationHour $reservationHour)
    {
        try {
            return new ReservationHourResource($this->service->update($request, $reservationHour));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(ReservationHour $reservationHour)
    {
        try {
            return new ReservationHourResource($reservationHour);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(  ReservationHour $reservationHour )
    {
        try {
            $reservationHour->delete();
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
