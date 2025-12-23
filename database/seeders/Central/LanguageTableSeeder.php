<?php

namespace Database\Seeders\Central;


use App\Enums\Status;
use App\Http\Controllers\Image\StorageController;
use App\Models\Language;
use Appwrite\AppwriteException;
use Illuminate\Database\Seeder;

//use Spatie\MediaLibrary\MediaCollections\Models\Media;


class LanguageTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     * @throws AppwriteException
     */
    public function run()
    {

        $spanishLanguageArray = [
            'name'       => 'Spanish',
            'code'       => 'es',
            'status'     => Status::ACTIVE
        ];

        $englishLanguageArray = [
            'name'       => 'English',
            'code'       => 'en',
            'status'     => Status::ACTIVE
        ];

        if (Language::where(['code' => $spanishLanguageArray['code']])->first() == null){
            $spanishLanguage = Language::create($spanishLanguageArray);
            $manager = new StorageController();

            if(file_exists(public_path('/images/language/spanish.png'))) {
                $manager->alwaysSaveAnImage(Language::class, $spanishLanguage->id, public_path('/images/language/spanish.png'), 'PATH');
                $spanishLanguage->flag = $manager->hasFirstFile( Language::class, $spanishLanguage->id);
                $spanishLanguage->update();
                //$spanishLanguage->addMedia(public_path('/images/language/spanish.png'))->preservingOriginal()->toMediaCollection('language');

                //guardar url de todas la imagenes - cambiar a imagen por imagen
    //            $array = Media::where('url_default', '=' ,null)->get();
    //            foreach($array as $media){
    //                $media->url_default = $media->getUrl();
    //                $media->save();
    //            }
            }
        }

        if (Language::where(['code' => $englishLanguageArray['code']])->first() == null){
            $englishLanguage = Language::create($englishLanguageArray);
            if (file_exists(public_path('/images/language/english.png'))) {
                $manager->alwaysSaveAnImage(Language::class, $englishLanguage->id, public_path('/images/language/english.png'), 'PATH');
                $englishLanguage->flag = $manager->hasFirstFile( Language::class, $englishLanguage->id);
                $englishLanguage->update();
    //            $englishLanguage->addMedia(public_path('/images/language/english.png'))->preservingOriginal()->toMediaCollection('language');
    //
    //            //guardar url de todas la imagenes - cambiar a imagen por imagen
    //            $array = Media::where('url_default', '=' ,null)->get();
    //            foreach($array as $media){
    //                $media->url_default = $media->getUrl();
    //                $media->save();
    //            }
            }
        }

    }
}
