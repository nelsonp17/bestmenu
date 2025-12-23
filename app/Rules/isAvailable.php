<?php

namespace App\Rules;

use App\Models\ReservationHour;
use Illuminate\Contracts\Validation\Rule;

class isAvailable implements Rule
{
    public int $opening_hour_id;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($opening_hour_id)
    {
        $this->opening_hour_id = $opening_hour_id;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        //
        $result = false;
        $schedules = ReservationHour::where(['is_active' => true, 'opening_hour_id' => $this->opening_hour_id])->get();

        $day = strtolower(date("l", strtotime($value)));


        foreach($schedules as $schedule){
            if($day == $schedule->name){
                $result = true;
            }
        }

        return $result;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Dia no disponible';
    }
}
