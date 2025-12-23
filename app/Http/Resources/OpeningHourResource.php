<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class OpeningHourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "day_of_week" => $this->day_of_week,
            "is_active" => $this->is_active,
            "hours" => $this->hours,
            "branch_id" => $this->branch_id,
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
