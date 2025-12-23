<?php

namespace Database\Seeders\Central;

use App\Http\Controllers\Image\StorageController;
use App\Models\Storage;
use Appwrite\AppwriteException;
use Illuminate\Database\Seeder;

class StorageGeneralSeeder extends Seeder
{
    public StorageController $storageController;
    public $elems = [
            ['name' => "default_product", 'id' => -1, "class_type" => ""],
            ['name' => "default_type_restaurant", 'id' => -1, "class_type" => ""],
            ['name' => "default_letter_section", 'id' => -1, "class_type" => ""],
            ['name' => "zona_1", 'id' => 1, "class_type" => "App\Models\Zone"],
            ['name' => "zona_2", 'id' => 2, "class_type" => "App\Models\Zone"],
            ['name' => "zona_3", 'id' => 3, "class_type" => "App\Models\Zone"],
            ['name' => "zona_4", 'id' => 4, "class_type" => "App\Models\Zone"],
            ['name' => "zona_5", 'id' => 5, "class_type" => "App\Models\Zone"],
            ['name' => "spanish", 'id' => 1, "class_type" => "App\Models\Language"],
            ['name' => "english", 'id' => 2, "class_type" => "App\Models\Language"],
            ['name' => "savory_and_satisfying", 'id' => 1, "class_type" => "App\Models\Offer"],
            ['name' => "uplifting_anytime", 'id' => 2, "class_type" => "App\Models\Offer"],
            ['name' => "cash-on-delivery", 'id' => 1, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "credit", 'id' => 2, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "paypal", 'id' => 3, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "stripe", 'id' => 4, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "flutterwave", 'id' => 5, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "paystack", 'id' => 6, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "sslcommerz", 'id' => 7, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "mollie", 'id' => 8, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "senangpay", 'id' => 9, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "bkash", 'id' => 10, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "paytm", 'id' => 11, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "razorpay", 'id' => 12, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "mercadopago", 'id' => 13, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "cashfree", 'id' => 14, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "payfast", 'id' => 15, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "skrill", 'id' => 16, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "phonepe", 'id' => 17, "class_type" => "App\Models\PaymentGateway"],
            ['name' => "telr", 'id' => 18, "class_type" => "App\Models\PaymentGateway"],
        ];

    /**
     * Run the database seeds.
     *
     * @return void
     * @throws AppwriteException
     */
    public function run()
    {
        $all = Storage::all();
        if($all->count() <= 0){
            // Manejador Storage
            $this->storageController = new StorageController();

            // imagenes de los productos
            $dir = "general";

            // crea todos los archivos en el storage
            $this->storageController->uploadDir($dir, function ($file, $tmp){
                $elems = $this->elems;
                $ext = ".webp";

                foreach ($elems as $item) {
                    $name = $item['name'].$ext;
                    if($tmp['name'] == $name){
                        $this->storageController->setData(
                            $item['class_type'],
                            $item['id'],//class id
                            $tmp['$id'],//fileId
                            $tmp['name'],//filename
                            $tmp['bucketId'],
                            $tmp['mimeType'],
                            1
                        );
                        // $this->storageController->update($tmp['$id'],$file,'',[],"File");
                        $this->storageController->save(new Storage());

                        // $this->storageController->alwaysSaveAnImage()
                        break;
                    }
                }
            });
        }

    }
}
