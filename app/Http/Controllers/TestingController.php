<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Services\LetterSectionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class TestingController extends Controller
{
    private LetterSectionService $letterSectionService;

    public function __construct()
    {
        parent::__construct();
        $this->letterSectionService = new LetterSectionService();

    }
    public function index(Request $request)
    {
        // asociar items a letter section
//        if($request->asociar_item){
//            try {
//                $this->letterSectionService->asociarItems();
//            } catch (Exception $exception) {
//                return response(['status' => false, 'message' => $exception->getMessage()], 422);
//            }
//        }


        // Si no existen registros de sucursales y compañia las registra
//        try{
//            //if($request->truncate_company){
//            //    DB::table('companies')->truncate();
//            //    DB::table('branches')->truncate();
//            //}
//
//            $company = Company::first();
//            $branch = Branch::first();
//
//            // Ejecutar el comando artisan 'cache:clear'
//            Artisan::call('cache:clear');
//
//            if(empty($company)){
//                Artisan::call('db:seed CompanyTableSeeder');
//            }
//
//            if(empty($branch)){
//                Artisan::call('db:seed BranchTableSeeder');
//            }
//
//
//        }catch (Exception $exception){
//            return response(['status' => false, 'message' => $exception->getMessage()], 422);
//        }

        // desactiva todos los paises menos españa
//        try {
//            if($request->disabled_country){
//                $this->disabledCountry();
//            }
//        } catch (Exception $exception) {
//            return response(['status' => false, 'message' => $exception->getMessage()], 422);
//        }


        // asocia con setting una company, la primera que encuentre
//        try {
//            $companyCurrent = Settings::group('company_current')->get("company");
//            if(empty($companyCurrent)){
//                Settings::group('company_current')->set('company',  Company::first());
//            }
//
//        } catch (Exception $exception) {
//            return response(['status' => false, 'message' => $exception->getMessage()], 422);
//        }

        // ejecuta un comando artisan
        try {
            if($request->command){
                Artisan::call($request->command);
            }
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }

        // ajustar menus
//        try {
//            if($request->config_menus){
//                DB::table('menus')->truncate();
//
//                Artisan::call('cache:clear');
//                Artisan::call('db:seed MenuTableSeeder');
//            }
//        } catch (Exception $exception) {
//            return response(['status' => false, 'message' => $exception->getMessage()], 422);
//        }

        return response()->json(['data' => true]);
    }


    // funcion para desactivar todos los paises menos españa
    private function disabledCountry()
    {
        // Desactivar todos los países excepto el que tiene cod_country = 782
        Country::whereNot('cod_country', 782)->update(['enable' => false]);
        Country::where('cod_country', 782)->update(['enable' => true]);
    }
}
