<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SettingController;
use App\Models\Setting;
use App\Models\Storage;
use App\Models\ThemeSetting;
use Exception;
use App\Services\ThemeService;
use App\Http\Requests\ThemeRequest;
use App\Http\Resources\ThemeResource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class ThemeController extends CrudAbstract
{
    public ThemeService $themeService;

    public function __construct(ThemeService $themeService)
    {
        parent::__construct();
        $this->themeService = $themeService;
        //$this->middleware(['permission:settings'])->only('update');
    }

    public function index()
    {
        return $this->exec(function () {
            return tenancy()->central(function () {
                $all = Setting::where(['group' => 'theme'])->get();
                $return = [];
                foreach ($all as $item) {
                    $return[$item->key] = $this->getTheme($item->key, $item->id);
                }
                return $return;
            });
        });
    }

    public function getTheme(string $theme, string $id)
    {
        $storage = $this->initManager();
        $url = $storage->hasFirstFile(ThemeSetting::class, $id);

        $src = "";
        if ($theme == 'logo' || $theme == 'theme_logo') {
            $src = 'theme-logo.png';
        } elseif ($theme == 'favicon' || $theme == 'theme_favicon_logo') {
            $src = 'theme-favicon-logo.png';
        } elseif ($theme == 'footer' || $theme == 'theme_footer_logo') {
            $src = 'theme-footer-logo.png';
        }

        if (empty($url)) {
            return asset("images/theme/$src");
        }
        return $url;
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function update(ThemeRequest $request)
    {
        return $this->tryCatch(function () use ($request) {
            SettingController::setGroup('theme', $request->validated());
            if ($request->theme_logo) {
                $setting = ThemeSetting::where('key', 'theme_logo')->first();
                $this->upload(ThemeSetting::class, $request->theme_logo, $setting->id);
            }
            if ($request->theme_favicon_logo) {
                $setting = ThemeSetting::where('key', 'theme_favicon_logo')->first();
                $this->upload(ThemeSetting::class, $request->theme_favicon_logo, $setting->id);
            }
            if ($request->theme_footer_logo) {
                $setting = ThemeSetting::where('key', 'theme_footer_logo')->first();
                $this->upload(ThemeSetting::class, $request->theme_footer_logo, $setting->id);
            }
            return $this->index();
        }, 500, true);
    }



    public function getLogo()
    {
        return $this->exec(function () {
            return tenancy()->central(function () {
                //$themeLogo = SettingController::get('theme', 'theme_logo');
                $themeLogo = Setting::where(['key' => 'theme_logo'])->first();
                return [
                    'logo_url' => $this->getTheme('theme_logo', $themeLogo->id),
                ];
            });
        });
    }


    public function setLogo(ThemeRequest $request)
    {
        $request->validate([
            'logo' => ['required', 'file', 'mimes:webp', 'max:2048']
        ]);
        $this->request = $request;
        return $this->exec(function () use ($request) {
            return tenancy()->central(function () use ($request) {
                $setting = Setting::where('key', 'theme_logo')->first();
                $this->upload(ThemeSetting::class, 'logo', $setting->id);
                SettingController::set("theme", "theme_logo", "Logo");
            });
        });
    }


    public function deleteLogo()
    {
        return $this->exec(function () {
            return tenancy()->central(function () {
                $setting =  Setting::where('key', 'theme_logo')->first();
                $this->deleteFile(ThemeSetting::class, $setting->id);
            });
        });
    }


    public function getHeaders()
    {
        try {
            $faviconUrl = $this->themeService->getFaviconLogoAttribute();
            $metaTags = $this->themeService->getMetaTags(true);
            return response([
                'status' => true,
                'data' => [
                    'favicon_url' => $faviconUrl,
                    'basic_meta_tags' => $metaTags,
                ],
            ]);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
    // metodo para actualizar el favicon y los meta tags
    // public function setHeaders(ThemeRequest $request)
    // {
    //     try {
    //         $request->validate([
    //             'favicon_logo' => ['required', 'file', 'mimes:mimes:png,svg,webp,ico', 'max:2048'], // 2MB max size

    //             'meta_tags.*.name'=> ['string','required','max:255'],
    //             'meta_tags.*.content'=>['string','required','max:255']
    //         ]);
    //         $faviconUrl = $this->themeService->setFaviconLogo($request);
    //         $this->themeService->setMetaTags($request);
    //         return response(['status' => true, 'message' => 'Headers updated successfully','url'=>$faviconUrl]);
    //     } catch (Exception $exception) {
    //         return response(['status' => false, 'message' => $exception->getMessage()], 422);
    //     }
    // }

    public function setFaviconLogo(FormRequest $request)
    {
        $request->validate([
            // 'favicon_logo' => ['required', 'file', 'mimes:png,svg,webp,ico', 'max:2048']
            'favicon_logo' => ['required', 'file', 'mimes:png,svg,webp,ico']
        ]);

        $this->request = $request;
        return $this->exec(function () use ($request) {
            return tenancy()->central(function () use ($request) {
                $setting = Setting::where('key', 'theme_favicon_logo')->first();
                $this->upload(ThemeSetting::class, 'favicon_logo', $setting->id);

                // Obtener el file_id del archivo recién guardado
                $storageRecord = Storage::where([
                    'class_type' => 'App\\Models\\ThemeSetting',
                    'class_id' => $setting->id,
                    'tenant_id' => 'central'
                ])->first();

                if ($storageRecord) {
                    SettingController::set("theme", "theme_favicon_logo", $storageRecord->file_id);
                }

                // Obtener la URL del favicon después de guardarlo
                $faviconUrl = $this->themeService->getFaviconLogoAttribute();

                return response([
                    'status' => true,
                    'message' => 'Favicon guardado correctamente',
                    'url' => $faviconUrl
                ]);
            });
        });
    }



    public function setBasicMetaTags(FormRequest $request)
    {
        try {
            $request->validate([
                'meta_tags.*.title' => ['string', 'required', 'max:255'],
                'meta_tags.*.description' => ['string', 'required', 'max:255']
            ]);
            $this->themeService->setMetaTags($request, true);
            return response(['status' => true, 'message' => 'Basic meta tags updated successfully']);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }



    public function getCustomMetaTags()
    {
        try {
            $metaTags = $this->themeService->getMetaTags(false);
            return response([
                'status' => true,
                'data' => [
                    'custom_meta_tags' => $metaTags,
                ],
            ]);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
    public function setCustomMetaTags(FormRequest $request)
    {
        try {
            $request->validate([
                'meta_tags.*.name' => ['string', 'required', 'max:255'],
                'meta_tags.*.content' => ['string', 'required', 'max:255']
            ]);
            $this->themeService->setMetaTags($request, false);
            return response(['status' => true, 'message' => 'Custom meta tags updated successfully']);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    public function deleteCustomMetaTag(FormRequest $request)
    {
        $request->validate([
            'name' => ['string', 'required', 'max:255'],
        ]);
        try {
            $message = $this->themeService->deleteCustomMetaTag($request);
            return response(['status' => true, 'message' => $message]);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function listLogic() {}

    public function storeLogic() {}
}
