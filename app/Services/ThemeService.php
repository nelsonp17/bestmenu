<?php

namespace App\Services;

use App\Http\Controllers\Image\StorageController;
use App\Http\Controllers\SettingController;
use Exception;
use App\Models\ThemeSetting;
use App\Http\Requests\ThemeRequest;
use App\Models\Setting;
use App\Models\Storage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class ThemeService
{

    /**
     * @throws Exception
     */
    public function list()
    {
        try {
            return  tenancy()->central(function ($tenant) {

                return SettingController::all('theme');
            });
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }

    /**
     * @throws Exception
     */
    public function update(ThemeRequest $request)
    {

        try {
            SettingController::setGroup('theme', $request->validated());
            if ($request->theme_logo) {
                $setting = ThemeSetting::where('key', 'theme_logo')->first();
                //                $setting->clearMediaCollection('theme-logo');
                //                $setting->addMediaFromRequest('theme_logo')->toMediaCollection('theme-logo');
                //guardar url de todas la imagenes - cambiar a imagen por imagen
                //                $array = Media::where('url_default', '=' ,null)->get();
                //                foreach($array as $media){
                //                    $media->url_default = $media->getUrl();
                //                    $media->save();
                //                }
            }
            if ($request->theme_favicon_logo) {
                $setting = ThemeSetting::where('key', 'theme_favicon_logo')->first();
                //                $setting->clearMediaCollection('theme-favicon-logo');
                //                $setting->addMediaFromRequest('theme_favicon_logo')->toMediaCollection('theme-favicon-logo');
                //                //guardar url de todas la imagenes - cambiar a imagen por imagen
                //                $array = Media::where('url_default', '=' ,null)->get();
                //                foreach($array as $media){
                //                    $media->url_default = $media->getUrl();
                //                    $media->save();
                //                }
            }
            if ($request->theme_footer_logo) {
                $setting = ThemeSetting::where('key', 'theme_footer_logo')->first();
                //                $setting->clearMediaCollection('theme-footer-logo');
                //                $setting->addMediaFromRequest('theme_footer_logo')->toMediaCollection('theme-footer-logo');
                //                //guardar url de todas la imagenes - cambiar a imagen por imagen
                //                $array = Media::where('url_default', '=' ,null)->get();
                //                foreach($array as $media){
                //                    $media->url_default = $media->getUrl();
                //                    $media->save();
                //                }
            }
            return $this->list();
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            throw new Exception($exception->getMessage(), 422);
        }
    }


    public function setLogo(FormRequest $request): string
    {
        try {
            //buscamos el setting
            $setting =  Setting::where('key', 'theme_logo')->first();
            $storage = new StorageController();
            //guardamos la imagen relacionada al setting
            $storage->alwaysSaveAnImage('theme', $setting->id, $request->file("logo"));
            $url = $storage->hasFirstFile('theme', $setting->id);

            $fileId = Storage::where(['class_type' => 'theme', "class_id" => $setting->id])->first()->file_id;
            SettingController::set('theme', 'theme_logo', $fileId);
            if (empty($url)) {
                return asset('images/theme/theme-logo.png');
            }
            return $url;
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            throw new Exception($th->getMessage(), 422);
        }
    }

    public function getLogoAttribute()
    {
        return  tenancy()->central(function ($tenant) {

            $setting =  Setting::where('key', 'theme_logo')->first();
            $storage = new StorageController();
            $url = $storage->hasFirstFile('theme', $setting->id);
            if (empty($url)) {
                return asset('images/theme/theme-logo.png');
            }
            return $url;
        });
    }


    public function deleteLogo()
    {
        try {
            $setting =  Setting::where('key', 'theme_logo')->first();
            $storage = new StorageController();
            $storage->alwaysDeleteAnImage('theme', $setting->id);
            SettingController::set('theme', 'theme_logo', null);
            return response()->json(['status' => true, 'message' => 'Logo deleted successfully']);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            throw new Exception($th->getMessage(), 422);
        }
    }


    public function setFaviconLogo(FormRequest $request): string
    {
        try {

            //buscamos el setting
            $setting =  Setting::where('key', 'theme_favicon_logo')->first();
            $storage = new StorageController();
            //guardamos la imagen relacionada al setting
            $storage->alwaysSaveAnImage('theme', $setting->id, $request->file("favicon_logo"));
            $url = $storage->hasFirstFile('theme', $setting->id);

            $fileId = Storage::where(['class_type' => 'theme', "class_id" => $setting->id])->first()->file_id;
            SettingController::set('theme', 'theme_favicon_logo', $fileId);
            if (empty($url)) {
                return asset('images/theme/theme-footer-logo.png');
            }
            return $url;
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            throw new Exception($th->getMessage(), 422);
        }
    }

    public function getFaviconLogoAttribute()
    {
        return  tenancy()->central(function ($tenant) {

            $setting =  Setting::where('key', 'theme_favicon_logo')->first();
            $storage = new StorageController();
            $url = $storage->hasFirstFile('App\\Models\\ThemeSetting', $setting->id);
            if (empty($url)) {
                return asset('images/theme/theme-favicon-logo.png');
            }
            return $url;
        });
    }





    public function setMetaTags(FormRequest $request, bool $isBasic)
    {
        try {
            // Access the first array of your request
            $metaTags = $request->all();
            $firstArray = reset($metaTags); // gets the first array in the request
            $group = $isBasic ? 'basic_meta_tags' : 'custom_meta_tags';
            $key = $isBasic ? 'title' : 'name';
            $valueName = $isBasic ? 'description' : 'content';
            foreach ($firstArray as $metaTag) {
                // Check if the value is an array
                if ($isBasic) {

                    SettingController::set($group, 'title', $metaTag[$key]);
                    SettingController::set($group, 'description', $metaTag[$valueName]);
                } else {
                    SettingController::set($group, $metaTag[$key], $metaTag[$valueName]);
                }
            }
            return response()->json(['status' => true, 'message' => 'Meta tags updated successfully']);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            throw new Exception($th->getMessage(), 422);
        }
    }


    public function deleteCustomMetaTag(FormRequest $request)
    {
        try {
            // Delete all meta tags
            SettingController::delete('custom_meta_tags', $request->name);
            return response()->json(['status' => true, 'message' => 'Meta tag deleted successfully']);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            throw new Exception($th->getMessage(), 422);
        }
    }


    public function getMetaTags(bool $isBasic = false)
    {
        //si isBasic es true, devuelve los basic meta tag, si es false devuelve los custom
        try {
            return  tenancy()->central(function ($tenant) use ($isBasic) {

                $group = $isBasic ? 'basic_meta_tags' : 'custom_meta_tags';
                $keyName = $isBasic ? 'title' : 'name';
                $valueName = $isBasic ? 'description' : 'content';
                $metaTags = SettingController::all($group);

                if ($isBasic) {
                    // If basic meta tags, we need to transform the data
                    $metaTags = [
                        'title' => $metaTags['title'] ?? '',
                        'description' => $metaTags['description'] ?? ''
                    ];
                    return $metaTags;
                } else {

                    $transformedMetaTags = collect($metaTags)->map(fn($value, $key) => [
                        $keyName => $key,
                        $valueName => $value
                    ])->values()->all();
                }

                return $transformedMetaTags;
            });
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            throw new Exception($th->getMessage(), 422);
        }
    }
}
