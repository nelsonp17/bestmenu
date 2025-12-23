<?php

namespace Database\Seeders\Central;


//use App\Enums\Status;
//use App\Http\Controllers\Image\StorageController;
use App\Models\AllowedOriginDiner;
use Illuminate\Database\Seeder;

//use App\Models\Language;
//use Spatie\MediaLibrary\MediaCollections\Models\Media;


class AllowedOriginDinerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $origins = [
            'https://bestmenu.es',
            'http://bestmenu.es',
            'http://localhost:3000',
            'http://localhost:8080',
        ];

        foreach ($origins as $origin) {
            try{
                if (AllowedOriginDiner::where('origin', $origin)->first()) {
                    continue;
                }
            }catch (\Exception $e){}
            $allowedOrigin = new AllowedOriginDiner();
            $allowedOrigin->origin = $origin;
            $allowedOrigin->save();
        }
    }
}
