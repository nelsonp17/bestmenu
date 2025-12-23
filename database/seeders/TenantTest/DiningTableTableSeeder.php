<?php

namespace Database\Seeders\TenantTest;

use App\Http\Controllers\Image\StorageController;
use App\Models\DiningTable;
use Appwrite\AppwriteException;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DiningTableTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public array $tables = [
        [
            'table_number'      => 1,
            'branch_id'         => 1,
            'zone_id'           => 1,
            'maximum_capacity'  => 10,
            'minimum_capacity'  => 1,
            'join'              => 5,
            'description'       => 'Descripcion mesa 1'
        ],
        [
            'table_number'      => 2,
            'branch_id'         => 1,
            'zone_id'           => 1,
            'maximum_capacity'  => 5,
            'minimum_capacity'  => 1,
            'join'              => 5,
            'description'       => 'Descripcion mesa 2'
        ],
        [
            'table_number'      => 3,
            'branch_id'         => 1,
            'zone_id'           => 1,
            'maximum_capacity'  => 8,
            'minimum_capacity'  => 1,
            'join'              => 5,
            'description'       => 'Descripcion mesa 3'
        ],
        [
            'table_number'      => 4,
            'branch_id'         => 1,
            'zone_id'           => 1,
            'maximum_capacity'  => 5,
            'minimum_capacity'  => 1,
            'join'              => 5,
            'description'       => 'Descripcion mesa 4'
        ]
    ];

    /**
     * @throws AppwriteException
     */
    public function run(): void
    {
        foreach ($this->tables as $table) {
            $ext = "svg";
            $filename = Str::random(10) . $ext;
            $url = URL::to('/') . "/#/menu/" . $table['table_number'];
            $path = "app/public/qr_codes/$filename.$ext";

            if (!File::exists(storage_path('app/public/qr_codes/'))) {
                File::makeDirectory(storage_path('app/public/qr_codes/'));
            }
            QrCode::format('svg')->size(200)->generate($url, storage_path($path));

            $dining = new DiningTable();
            $dining['table_number'] = $table['table_number'];
            $dining['description'] = $table['description'];
            $dining['maximum_capacity'] = $table['maximum_capacity'];
            $dining['minimum_capacity'] = $table['minimum_capacity'];
            $dining['branch_id'] = $table['branch_id'];
            $dining['zone_id'] = $table['zone_id'];
            $dining['join'] = $table['join'];
            $dining->save();

            $manager = new StorageController();
            $id = $dining->id;
            $file = storage_path($path);

            $manager->alwaysSaveAnImage(DiningTable::class, $id, $file, 'Path');

            File::delete($file);
        }
    }
}
