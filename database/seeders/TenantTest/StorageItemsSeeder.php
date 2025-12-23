<?php

namespace Database\Seeders\TenantTest;

use App\Http\Controllers\Image\StorageController;
use App\Models\Storage;
use Appwrite\AppwriteException;
use Illuminate\Database\Seeder;

class StorageItemsSeeder extends Seeder
{
    public StorageController $storageController;
    public $items_filename = [
            ['name' => "soda_(can)", 'id' => 55],
            ['name' => "soda_(bottle)", 'id' => 54],
            ['name' => "mojito", 'id' => 53],
            ['name' => "iced_coffee", 'id' => 52],
            ['name' => "homemade_lemonade", 'id' => 51],
            ['name' => "espresso", 'id' => 50],
            ['name' => "chai_latte", 'id' => 49],
            ['name' => "cappuccino", 'id' => 48],
            ['name' => "potato_pancakes", 'id' => 47],
            ['name' => "onion_rings", 'id' => 46],
            ['name' => "homemade_mashed_potato", 'id' => 45],
            ['name' => "french_fries", 'id' => 44],
            ['name' => "baked_potato", 'id' => 43],
            ['name' => "wonton_soup", 'id' => 42],
            ['name' => "hot_&_sour_soup", 'id' => 41],
            ['name' => "egg_drop_soup", 'id' => 40],
            ['name' => "chicken_noodles_soup", 'id' => 39],
            ['name' => "roasted_salmon_salad", 'id' => 38],
            ['name' => "poached_pear_salad", 'id' => 37],
            ['name' => "mix_vegetables_salad", 'id' => 36],
            ['name' => "fresh_tuna_salad", 'id' => 35],
            ['name' => "classic_caesar_salad", 'id' => 34],
            ['name' => "szechuan_shrimp", 'id' => 33],
            ['name' => "shrimp_with_broccoli", 'id' => 32],
            ['name' => "salmon_with_mix_vegetables", 'id' => 31],
            ['name' => "kung_pao_squid", 'id' => 30],
            ['name' => "szechuan_beef", 'id' => 29],
            ['name' => "pepper_steak_with_onions", 'id' => 28],
            ['name' => "beef_with_mix_vegetables", 'id' => 27],
            ['name' => "beef_with_broccoli", 'id' => 26],
            ['name' => "yemete_kudasai_chicken", 'id' => 25],
            ['name' => "sweet_&_sour_chicken", 'id' => 24],
            ['name' => "sesame_chicken", 'id' => 23],
            ['name' => "kung_pao_chicken", 'id' => 22],
            ['name' => "hentai_chicken", 'id' => 21],
            ['name' => "steak_sandwich", 'id' => 20],
            ['name' => "plain_grilled_chicken", 'id' => 19],
            ['name' => "chicken_mushroom", 'id' => 18],
            ['name' => "bbq_pulled_pork", 'id' => 17],
            ['name' => "bbq_chicken", 'id' => 16],
            ['name' => "vegan_royale", 'id' => 15],
            ['name' => "vegan_hum-burger_with_cheese", 'id' => 14],
            ['name' => "plant_based_whopper", 'id' => 13],
            ['name' => "plant_based_bacon", 'id' => 12],
            ['name' => "whopper", 'id' => 11],
            ['name' => "peppercorn_anger", 'id' => 10],
            ['name' => "cheeseburger", 'id' => 9],
            ['name' => "bacon_double_cheeseburger", 'id' => 8],
            ['name' => "american_bbq_single", 'id' => 7],
            ['name' => "american_bbq_double", 'id' => 6],
            ['name' => "vegetable_roll", 'id' => 5],
            ['name' => "vegetable_dumplings", 'id' => 4],
            ['name' => "fried_cheese_wonton", 'id' => 3],
            ['name' => "egg_roll", 'id' => 2],
            ['name' => "chicken_dumplings", 'id' => 1],
        ];

    /**
     * Run the database seeds.
     *
     * @return void
     * @throws AppwriteException
     */
    public function run()
    {
        // Manejador Storage
        $this->storageController = new StorageController();

        // imagenes de los productos
        $dir = "items";

        // guarda todos los archivos en el storage
        $this->storageController->uploadDir($dir, function ($file, $tmp){
            $items_filename = $this->items_filename;
            $ext = ".webp";
            $class_type = "App\Models\Item";

            foreach ($items_filename as $item) {
                $name = $item['name'].$ext;
                $class_id = $item['id'];
                if($tmp['name'] == $name){
                    $this->storageController->setData(
                        $class_type,
                        $class_id,
                        $tmp['$id'],
                        $tmp['name'],
                        $tmp['bucketId'],
                        $tmp['mimeType'],
                        1
                    );
                    $this->storageController->save(new Storage());
                    break;
                }
            }
        });
    }
}
