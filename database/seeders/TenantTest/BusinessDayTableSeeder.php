<?php

namespace Database\Seeders\TenantTest;

use App\Enums\Status;
use App\Models\BusinessDay;
use Illuminate\Database\Seeder;

class BusinessDayTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public array $days = [
        'Sunday',
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday'
    ];

    public function run()
    {
        $i=1;
        foreach ($this->days as $day) {
            BusinessDay::create([
                'code'   => $i,
                'name'   => $day,
                'status' => Status::ACTIVE,
            ]);

            $i++;
        }
    }
}
