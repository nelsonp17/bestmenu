<?php

namespace Database\Seeders\TenantTest;

use App\Http\Controllers\Image\StorageController;
use App\Models\Storage;
use Appwrite\AppwriteException;
use Illuminate\Database\Seeder;

class StorageMenuFoodSeeder extends Seeder
{
    public StorageController $storageController;

    public int $id = 1;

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
        $dir = "menu_food";

        // guarda todos los archivos en el storage
        for($i = 1; $i < 56; $i ++){
            $this->id = $i;
            $this->storageController->uploadDir($dir, function ($file, $tmp){
                $class_type = "App\Models\MenuFood";
                $class_id = $this->id;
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
            });
        }

    }
}
