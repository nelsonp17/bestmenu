<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Controllers\Admin\ThemeController;
use App\Models\CentralUser;
use App\Models\Company;
use App\Models\Setting;
use App\Models\ThemeSetting;
use App\Http\Controllers\Controller;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class RootController extends Controller
{
    public function __construct()
    {
        parent::__construct();

    }

    public function index()
    {
        $themeFavicon = ThemeSetting::where(['key' => 'theme_favicon_logo'])->first();
        $company = Company::first();
        $title = $company->name;
        //$title = 'Foodscan';
        $favIcon = $themeFavicon->getFaviconLogoAttribute();
        return view('central', ['favicon' => $favIcon, 'title' => $title]);
    }
    public function subscriptionExpiration()
    {
        $themeFavicon = ThemeSetting::where(['key' => 'theme_favicon_logo'])->first();
        $company = Company::first();
        $title = $company->name;
        //$title = 'Foodscan';
        $favIcon = $themeFavicon->getFaviconLogoAttribute();
        return view('subscriptionExpiration', ['favicon' => $favIcon, 'title' => $title]);
    }
    public function checkEmailSuperadmin(Request $request)
    {
        $themeFavicon = ThemeSetting::where(['key' => 'theme_favicon_logo'])->first();
        //$company = Company::first();
        $token = $request->input("token");
        $code = $request->input("code");

        if (!$token || !$code) {
            return redirect('/404');
        }

        $title = 'Verificar correo electrónico';
        $favIcon = $themeFavicon->getFaviconLogoAttribute();
        $key="very_account:email:.".$code;
        $dataJson = Redis::get($key);

        $checkEmail = false;
        $message = "El enlace de confirmación no es válido, ha expirado o ya ha sido utilizado. Por favor, intenta solicitar un nuevo enlace de confirmación o contacta con soporte si el problema persiste.";

        if ($dataJson) {
            $data = json_decode($dataJson, true);
            if($token == $data['token']){
                $checkEmail = true;
                $message = "Correo ya confirmado o confirmado exitosamente";

                $user = CentralUser::where(['email' => $data['email']])->first();
                if($user){
                    $user->update(['email_verified_at' => now()]);
                }
                Redis::del($key);
            }
        }


        return view('checkEmailSuperadmin', [
            'favicon' => $favIcon,
            'title' => $title,
            'checkEmail' => $checkEmail,
            'message' => $message,
        ]);
    }

    public function csrf()
    {
        return csrf_token();
    }

    public function tenant(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory
    {
        $title = \App\Http\Controllers\SettingController::get('company_current', 'company')['name'];
        $fav = tenancy()->central(function (){
            $controller = new ThemeController(new ThemeService());
            $favIcon = Setting::where(['key' => 'theme_favicon_logo'])->first();
            return $controller->getTheme("favicon", $favIcon->id);
        });
        return view('tenant', ['favicon' => $fav, 'title' => $title]);
    }
}
