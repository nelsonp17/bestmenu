<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    public static function get(string $group, string $key)
    {
        try {
            $setting = Setting::where(['group' => $group, 'key' => $key])->first();
            $payload = $setting ? $setting->payload : null;

            if ($payload==null) {
                return null;
            }
            $value = json_decode($payload, 1);

            return $value['value'];
        }catch (Exception $exception){
            Log::error("Error: get SettingController, $exception");
            return null;
        }
    }

    public static function all(string $group)
    {
        try {
            $group = Setting::select(["group", "key", "payload"])->where(['group' => $group])->get();

            $groupPayload = [];
            foreach ($group as $key => $item) {
                $payload = $item ? $item->payload : null;
                $value = json_decode($payload, 1);
                $groupPayload[$item->key] = $value['value'];
            }
            return $groupPayload;

        }catch (\Illuminate\Database\QueryException $exception){
            Log::error("Error: all SettingController, $exception");
            return [];
        }catch (Exception $exception){
            Log::error("Error: all SettingController, $exception");
            return [];
        }
    }

    public static function set(string $group, string $key, mixed $payload): string
    {
        //Se busca un setting, si se encuentra se actualiza el payload, si no se crea un nuevo setting
        $setting = Setting::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['payload' => json_encode(['value' => $payload])]
        );

        return $setting->id;
    }

    public static function setGroup(string $group, array $keyValue): void
    {
        foreach ($keyValue as $key => $value) {
            self::set($group, $key, $value);
        }
    }

    public static function delete(string $group, string $key): void
    {
        Setting::where(['group' => $group, 'key' => $key])->delete();
    }

    public static function deleteGroup(string $group): void
    {
        Setting::where(['group' => $group])->delete();
    }
}
