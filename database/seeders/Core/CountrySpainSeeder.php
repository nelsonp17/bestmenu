<?php

namespace Database\Seeders\Core;

use App\Models\Country;
use Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CountrySpainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $spain = Country::where('name_en', '=', "Spain")->get()->first();

        try {
            if($spain){
                $spain->enable = true;
                $spain->save();
            }
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            DB::rollBack();
            throw new Exception($exception->getMessage(), 422);
        }

    }
}
