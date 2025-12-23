<?php

namespace Database\Seeders\TenantTest;

use App\Enums\Status;
use App\Models\Offer;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OfferTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $offers = [
            [
                'name'       => 'Savory and Satisfying',
                'slug'       => Str::slug('Savory and Satisfying'),
                'amount'     => '5.00',
                'status'     => Status::ACTIVE,
                'start_date' => now(),
                'end_date'   => Carbon::now()->addDay(365),
                'start_time' => '06:00',
                'end_time'   => '24:00',
                'category_id'=> 1,
                'discount'   => '0.00',
                'title'      => 'Savory and Satisfying',
                'created_at' => now(),
                'updated_at' => now(),
              //  'offert_menu_id'  => 1,
                'offert_carta_id' => 1
            ],
            [
                'name'       => 'Uplifting Anytime',
                'slug'       => Str::slug('Uplifting Anytime'),
                'amount'     => '7.00',
                'status'     => Status::ACTIVE,
                'start_date' => now(),
                'end_date'   => Carbon::now()->addDay(365),
                'start_time' => '06:00',
                'end_time'   => '24:00',
                'category_id'=> 2,
                'discount'   => '0.00',
                'title'      => 'Uplifting Anytime',
                'created_at' => now(),
                'updated_at' => now(),
                'offert_menu_id'  => 2,
                //'offert_carta_id' => 2
            ]
        ];

        foreach ($offers as $offer) {
            $offerObject = Offer::create($offer);
            /*if (file_exists(
                public_path('/images/seeder/offer/' . strtolower(str_replace(' ', '_', $offer['name'])) . '.png')
            )) {*/
//                $offerObject->addMedia(
//                    public_path(
//                        '/images/seeder/offer/' . strtolower(str_replace(' ', '_', $offer['name'])) . '.png'
//                    )
//                )->preservingOriginal()->toMediaCollection('offer');

                //guardar url de todas la imagenes - cambiar a imagen por imagen
//                $array = Media::where('url_default', '=' ,null)->get();
//                foreach($array as $media){
//                    $media->url_default = $media->getUrl();
//                    $media->save();
//                }
//            }
        }
    }
}
