<?php

namespace Database\Seeders\TenantTest;


use App\Enums\Activity;
use App\Http\Controllers\SettingController;
use Illuminate\Database\Seeder;

class OrderSetupTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SettingController::setGroup('order_setup', [
            'order_setup_food_preparation_time'        => "30",
            'order_setup_schedule_order_slot_duration' => "30",
            'order_setup_takeaway'                     => Activity::ENABLE,
            'order_setup_delivery'                     => Activity::ENABLE,
            'order_setup_free_delivery_kilometer'      => "2",
            'order_setup_basic_delivery_charge'        => "1",
            'order_setup_charge_per_kilo'              => "1"
        ]);
    }
}
