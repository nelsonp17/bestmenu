<?php

namespace Database\Seeders\Central;

use App\Http\Controllers\SettingController;
use Illuminate\Database\Seeder;

class ThemeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SettingController::setGroup('theme', [
            'theme_logo'         => "",
            'theme_favicon_logo' => "",
            'theme_footer_logo'  => "",
        ]);
    }
}
