<?php

namespace App\Http\Resources;

use App\Http\Controllers\UtilsController;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ReservationHourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $expiration_time = optional($this->expiration_time) == null;
        $interval = ($expiration_time==null) ? 0 : $expiration_time;
        $times = $this->reservation_times;

        $diff = ($interval > 0 && !empty($times)) ? UtilsController::intervalTimeReservationHour($times, $interval) : null;

        // Safely check for the relationship to prevent UUID errors
        $openingHourIsActive = false;
        if (Str::isUuid($this->opening_hour_id) && $this->openingHour) {
            $openingHourIsActive = $this->openingHour->is_active;
        }

        return [
            "id" => $this->id,
            "day_of_week" => $this->day_of_week,
            "reservation_times" => (!empty($diff)) ? $diff : $times ?? [],
            "expiration_time" => $this->expiration_time,
            "opening_hour_id" => $this->opening_hour_id,
            "is_active" => $this->is_active,
            "opening_hour_active" => $openingHourIsActive,
            "active" => $openingHourIsActive ? $this->is_active : false
        ];
    }


    private function formatTime($key)
    {
        if (isset($this->schedules[$key])) {
            // Parse the time string into a Carbon instance
            $parsedTime = Carbon::parse($this->schedules[$key]);
            // Format the time as desired (e.g., "hora:15 minutos:05, segundos:25")
            return [
                'hours' => $parsedTime->format('H'),
                'minutes' => $parsedTime->format('i'),
                'seconds' => $parsedTime->format('s'),
            ];
        } else {
            // Retornar null si la clave no está presente
            return null;
        }
    }
}
