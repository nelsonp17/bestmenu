<?php

namespace Database\Seeders\TenantTest;

use App\Enums\Status;
use App\Models\Zone;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ZoneTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public array $zonas = [
        'Zona 1',
        'Zona 2',
        'Zona 3',
        'Zona 4',
        'Zona 5',
    ];

    public function run()
    {
        foreach ($this->zonas as $zona) {
            $newZona = Zone::create([
                'name' => $zona,
                'slug' => Str::slug($zona),
                'description' => null,
                'status' => Status::ACTIVE,
                'branch_id' => 1,
            ]);

            if (file_exists(public_path('/images/seeder/zone/' . strtolower(str_replace(' ', '_', $zona)) . '.png'))) {
//                $newZona->addMedia(
//                    public_path('/images/seeder/zone/' . strtolower(str_replace(' ', '_', $zona)) . '.png')
//                )->preservingOriginal()->toMediaCollection('zone');

                //guardar url de todas la imagenes - cambiar a imagen por imagen
//                $array = Media::where('url_default', '=', null)->get();
//                foreach ($array as $media) {
//                    $media->url_default = $media->getUrl();
//                    $media->save();
//                }
            }
        }
    }
}
