<?php

namespace App\Http\Controllers\Frontend;


use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Resources\SettingResource;
use App\Models\Company;
use App\Models\CoreCompany;
use App\Models\Mobile\Restaurant;
use Exception;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Image\StorageController;
use App\Http\Controllers\SettingController as Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SettingController extends CrudAbstract
{
    public function __construct()
    {
        parent::__construct();
    }

    public function super_index()
    {
        $company = Company::first();
        $current = Setting::all('company_current');
        if(count($current) == 0){
            if($company->super_admin){
                Setting::set("company_current", "company", $company->toArray());
            }
        }

        $array = [];
        $company_ = Setting::get('company_current', 'company');
        $array = array_merge($array, [
            'company_name'                        => $company_['name'],
            'company_email'                       => $company_['email'],
            'company_phone'                       => $company_['phone'],
            'company_address'                     => $company_['address'],
        ]);
        $array = array_merge($array, Setting::all('theme'));

        return ['data' =>$array];
    }

    public function index()
    {
        try {
            $array = [];
            $array = array_merge($array, Setting::all('company_current'));
            $array = array_merge($array, Setting::all('site'));
            $array = array_merge($array, Setting::all('site-admin'));
            $array = array_merge($array, Setting::all('theme'));
            $array = array_merge($array, Setting::all('otp'));
            $array = array_merge($array, Setting::all('social_media'));
            $array = array_merge($array, Setting::all('notification'));
            $array = array_merge($array, Setting::all('order_setup'));

            return new SettingResource($array);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function getLogo(){
        try {
            $company = Setting::all('company_current');
//            $slug= Setting::get('company', 'slug');
//            $restaurant = tenancy()->tenant->tenancyCompany->company;
//            $url = $restaurant->logo;
            $storage = new StorageController();
            $url = $storage->hasFirstFile(CoreCompany::class, $company['company']['id']);
            if(empty($url)){
                $url=  $storage->hasFirstFileForName("default_company_logo.webp", "", -1);
            }

            return response([
                'data'=>[
                    'cover'=>$url,
                    'thumb'=>$url,
                ]
            ]);
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function storeLogo(Request $request){
        try {
            // return response(['status' => false, 'message' => $request], 422);

            $validated = $request->validate([
                'image'=> ['required', 'image', 'mimes:jpg,jpeg,png']
            ]);

            // validar la imagen
            $this->request = $request;
            if ($this->request->hasFile('image')) {
                $error = $this->validateImage("image", [
                    'width' => 512,
                    'height' => 512
                ]);
                if(count($error) > 0){
                    return response()->json([
                        'message' => 'La imagen no es válida',
                        "errors" => [
                            "image" => $error
                        ]
                    ], 422);
                }
            }

//            $restaurant = tenancy()->tenant->tenancyCompany->company;
            $current = Setting::all('company_current');
            $restaurant_id = $current['company']['id'];
            // return response($current['company']['name']);
            DB::transaction(function () use ($request,$restaurant_id){
                //en setting guardamos el slug del archivo
//                $setting = Setting::set('company','slug',Str::slug($current['company']['name']));
                $storage = new StorageController();
                if($request->hasFile('image')){
                    //en storage guardamos el id de la compañia a la que pertenece el logo
                    $storage->alwaysSaveAnImage(CoreCompany::class, $restaurant_id, $request->file('image'));
                    $url = $storage->hasFirstFile(CoreCompany::class, $restaurant_id);

                    $restaurant = Restaurant::where("id", $restaurant_id)->first();
                    $restaurant->logo = $url;
                    $restaurant->update();
                }

            });

            return response(['status' => true, 'message' => 'subida correctamente en '.$restaurant_id, 200]);



        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function loadTheme()
    {

    }

    public function listLogic()
    {
        // TODO: Implement listLogic() method.
    }

    public function storeLogic()
    {
        // TODO: Implement storeLogic() method.
    }
}
