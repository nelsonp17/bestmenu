<?php

namespace Database\Seeders\Tenant;

use App\Models\Branch;
use App\Models\LetterSection;
use Illuminate\Database\Seeder;

//use Spatie\MediaLibrary\MediaCollections\Models\Media;

class LetterSectionSeeder extends Seeder
{
    public $tables = [
        ['name' => 'Bebidas', 'order' => 1, 'description' => 'Bebidas descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Principal', 'order' => 2, 'description' => 'Principal descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Postres', 'order' => 3, 'description' => 'Postres descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Entradas', 'order' => 4, 'description' => 'Entradas descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
        ['name' => 'Ensaladas', 'order' => 5, 'description' => 'Ensaladas descripción', 'status' => 'ACTIVE', 'image' => 'https://dummyimage.com/74x48/000/fff'],
    ];

    public $tables2 = [
        ['letter_section_id' => 1, 'item_id' => 55],
    ];

    public function run()
    {
        $firstBranch = Branch::first();
        foreach ($this->tables as $table) {
            $letter = LetterSection::create([
                'name' => $table['name'],
                'order' => $table['order'],
                'description' => $table['description'],
                'status' => $table['status'],
                "branch_id" => $firstBranch->id,
//                'image' => $table['image'],
            ]);

//            $letter
//                ->addMediaFromUrl($table['image'])
//                ->toMediaCollection('letter-section');

            //guardar url de todas la imagenes - cambiar a imagen por imagen
//            $array = Media::where('url_default', '=' ,null)->get();
//            foreach($array as $media){
//                $media->url_default = $media->getUrl();
//                $media->save();
//            }
        }

//        foreach ($this->tables2 as $table) {
//            LetterSectionItem::create([
//                'letter_section_id' => $table['letter_section_id'],
//                'item_id' => $table['item_id']
//            ]);
//        }
    }
}
