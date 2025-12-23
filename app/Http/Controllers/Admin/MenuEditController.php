<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SettingController;
use Illuminate\Http\Request;
use Exception;

class MenuEditController extends Controller
{
    private string $group = "menu-letter";
    private string $salads = "salads";
    private string $starters = "starters";
    private string $desserts = "desserts";
    private string $drinks = "drinks";
    private string $main_dish = "main_dish";
    public function __construct(){

    }
    private function findMenu($find): bool|string
    {
        return match ($find) {
            $this->salads => $this->salads,
            $this->starters => $this->starters,
            $this->desserts => $this->desserts,
            $this->drinks => $this->drinks,
            $this->main_dish => $this->main_dish,
            default => false,
        };
    }
    public function change(Request $request){
        try{
            $slug = $request->input('slug');
            $new_value = $request->input('new_name');
            $find = $this->findMenu($slug);
            if($find == false){
                return response()->json(['message' => 'slug not found', 'status' => false], 402);
            }

            SettingController::set($this->group, $slug, $new_value);
            return response()->json(['data' => 'operation success', 'status' => true]);

        }catch (Exception $exception){
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
    public function getAll()
    {
        try{
            $salads = SettingController::get($this->group, $this->salads);
            $starters = SettingController::get($this->group, $this->starters);
            $desserts = SettingController::get($this->group, $this->desserts);
            $drinks = SettingController::get($this->group, $this->drinks);
            $main_dish = SettingController::get($this->group, $this->main_dish);
            $data = [
                'salads' =>  (empty($salads)) ? 'salads' : $salads,
                'starters' => (empty($starters)) ? 'entrees' : $starters,
                'desserts' => (empty($desserts)) ? 'desserts' : $desserts,
                'drinks' => (empty($drinks)) ? 'drinks' : $drinks,
                'main_dish' => (empty($main_dish)) ? 'main_dish' : $main_dish,
            ];

            return response()->json(['data' => $data, 'status' => true]);

        }catch (Exception $exception){
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
