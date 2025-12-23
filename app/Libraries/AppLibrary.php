<?php

namespace App\Libraries;

//use App\Enums\AmountType;
use App\Enums\CurrencyPosition;
use App\Http\Controllers\SettingController;
use App\Models\Branch;
use App\Models\Currency;
use App\Services\SiteAdminService;
//use App\Models\ProductVariation;
use App\Models\Tax;
use App\Models\TenantUser;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;
use JetBrains\PhpStorm\ArrayShape;
//use Smartisan\Settings\Facades\Settings;

class AppLibrary
{
    public static $CURRENCY_POSITION = null;
    public static $CURRENCY_SYMBOL = null;
    public static $CURRENCY_DECIMAL_POINT = null;
    public static $DATE_FORMAT = null;
    public static $TIME_FORMAT = null;
    public static bool $setInit = false;

    public static function init(): void {
        if(self::$setInit) return;

        // Inicializar con valores por defecto
        self::$CURRENCY_SYMBOL = env('CURRENCY_SYMBOL', '$');
        self::$CURRENCY_POSITION = env('CURRENCY_POSITION', CurrencyPosition::LEFT);
        self::$CURRENCY_DECIMAL_POINT = env('CURRENCY_DECIMAL_POINT', 2);
        self::$DATE_FORMAT = env('DATE_FORMAT', 'Y-m-d');
        self::$TIME_FORMAT = env('TIME_FORMAT', 'H:i:s');

        // Intentar obtener configuración desde la base de datos (solo si es posible)
        try {
            // Solo intentar si el usuario está autenticado
            if (Auth::check()) {
                // Intentar obtener branch actual
                $branchId = self::branchChecking(null);

                if ($branchId) {
                    $branch = Branch::find($branchId);

                    if ($branch) {
                        // Intentar obtener configuración desde SiteAdmin
                        $siteAdminService = new SiteAdminService();
                        $siteAdmin = $siteAdminService->list($branch);

                        if ($siteAdmin && isset($siteAdmin->config['default_currency'])) {
                            $currencyId = $siteAdmin->config['default_currency'];

                            // Obtener la moneda desde la base de datos para conseguir el símbolo
                            $currency = Currency::find($currencyId);

                            if ($currency && $currency->symbol) {
                                self::$CURRENCY_SYMBOL = $currency->symbol;
                            }
                        }
                    }
                }
            }

            // Intentar obtener otras configuraciones desde SettingController
            $currencyPosition = SettingController::get('site', 'site_currency_position');
            $currencyDecimalPoint = SettingController::get('site', 'site_digit_after_decimal_point');
            $dateFormat = SettingController::get('site', 'site_date_format');
            $timeFormat = SettingController::get('site', 'site_time_format');

            // Actualizar solo si se encontraron valores válidos
            if ($currencyPosition !== null) {
                self::$CURRENCY_POSITION = $currencyPosition;
            }
            if ($currencyDecimalPoint !== null) {
                self::$CURRENCY_DECIMAL_POINT = $currencyDecimalPoint;
            }
            if ($dateFormat !== null) {
                self::$DATE_FORMAT = $dateFormat;
            }
            if ($timeFormat !== null) {
                self::$TIME_FORMAT = $timeFormat;
            }

        } catch (\Exception $e) {
            // Si hay cualquier error, mantener los valores por defecto
            // No hacer nada, ya se inicializaron los valores por defecto arriba
        }

        self::$setInit = true;
    }
    public static function date($date, $pattern = null): string
    {
        self::init();
        if (!$pattern) {
            $pattern = self::$DATE_FORMAT;
        }
        return Carbon::parse($date)->format($pattern);
    }

    public static function time($time, $pattern = null): string
    {
        self::init();
        if (!$pattern) {
            $pattern = self::$TIME_FORMAT;
        }
        return Carbon::parse($time)->format($pattern);
    }

    public static function datetime($dateTime, $pattern = null): string
    {
        self::init();
        if (!$pattern) {
            $pattern = self::$DATE_FORMAT . ', ' . self::$TIME_FORMAT;
        }
        return Carbon::parse($dateTime)->format($pattern);
    }

    public static function increaseDate($dateTime, $days, $pattern = null): string
    {
        self::init();
        if (!$pattern) {
            $pattern = self::$DATE_FORMAT;
        }
        return Carbon::parse($dateTime)->addDays($days)->format($pattern);
    }

    public static function deliveryTime($dateTime, $pattern = null): string
    {
        self::init();
        if (!$pattern) {
            $pattern = self::$TIME_FORMAT;
        }
        $explode = explode('-', $dateTime);
        if (count($explode) == 2) {
            return Carbon::parse(trim($explode[0]))->format($pattern) . ' - ' . Carbon::parse(trim($explode[1]))->format($pattern);
        }
        return '';
    }

    public static function associativeToNumericArrayBuilder($array): array
    {
        $i = 1;
        $buildArray = [];
        if (count($array)) {
            foreach ($array as $arr) {
                if (isset($arr['children'])) {
                    $children = $arr['children'];
                    unset($arr['children']);

                    $arr['parent'] = 0;
                    $buildArray[$i] = $arr;
                    $parentId = $i;
                    $i++;
                    foreach ($children as $child) {
                        $child['parent'] = $parentId;
                        $buildArray[$i] = $child;
                        $i++;
                    }
                } else {
                    $arr['parent'] = 0;
                    $buildArray[$i] = $arr;
                    $i++;
                }
            }
        }
        return $buildArray;
    }

    public static function numericToAssociativeArrayBuilder($array): array
    {
        $i = 0;
        $parentId = null;
        $parentIncrementId = null;
        $buildArray = [];
        if (count($array)) {
            foreach ($array as $arr) {
                if (!$arr['parent']) {
                    $parentId = $arr['id'];
                    $parentIncrementId = $i;
                    $buildArray[$i] = $arr;
                    $i++;
                }

                if ($arr['parent'] == $parentId) {
                    $buildArray[$parentIncrementId]['children'][] = $arr;
                }
            }
        }
        if ($buildArray) {
            foreach ($buildArray as $key => $build) {
                if ($build['url'] == "#" && !isset($build['children'])) {
                    unset($buildArray[$key]);
                }
            }
        }

        return $buildArray;
    }

    public static function permissionWithAccess(&$permissions, $rolePermissions): object
    {
        if ($permissions) {
            foreach ($permissions as $permission) {
                if (isset($rolePermissions[$permission->id])) {
                    $permission->access = true;
                } else {
                    $permission->access = false;
                }
            }
        }
        return $permissions;
    }

    public static function menu(&$menus, $permissions): array
    {
        if ($menus && $permissions) {
            foreach ($menus as $key => $menu) {
                if (isset($permissions[$menu['url']]) && !$permissions[$menu['url']]['access']) {
                    if ($menu['url'] != '#') {
                        unset($menus[$key]);
                    }
                }
            }
        }
        return $menus;
    }

    public static function pluck($array, $value, $key = null, $type = 'object'): array
    {
        $returnArray = [];
        if ($array) {
            foreach ($array as $item) {
                if ($key != null) {
                    if ($type == 'array') {
                        $returnArray[$item[$key]] = strtolower($value) == 'obj' ? $item : $item[$value];
                    } else {
                        $returnArray[$item[$key]] = strtolower($value) == 'obj' ? $item : $item->$value;
                    }
                } elseif ($value == 'obj') {
                    $returnArray[] = $item;
                } elseif ($type == 'array') {
                    $returnArray[] = $item[$value];
                } else {
                    $returnArray[] = $item->$value;
                }
            }
        }
        return $returnArray;
    }

    public static function username($name)
    {
        if ($name) {
            $username = strtolower(str_replace(' ', '', $name)) . rand(1, 999999);
            if (TenantUser::where(['username' => $username])->first()) {
                self::username($name);
            }
            return $username;
        }
        return null;
    }

    public static function name($firstName, $lastName): string
    {
        return $firstName . ' ' . $lastName;
    }

    public static function branchChecking($branch_id): int
    {
        if (Auth::check()) {
            $branch_id = $branch_id ?? null;
            if ($branch_id === null) {
                $branch_id = SettingController::get('site', 'site_default_branch');
            } elseif ($branch_id === 0) {
                if ($branch_id === Auth::user()->branch_id) {
                    $branch_id = 0;
                } else {
                    $branch_id = Auth::user()->branch_id;
                }
            } else {
                $branch_id = Auth::user()->branch_id;
            }
        }

        // Asegurar que siempre retornemos un entero
        return (int) ($branch_id ?? 0);
    }

    public static function amountCheck($amount, $attr = 'price'): object
    {
        $response = [
            'status' => true,
            'message' => ''
        ];

        if (!is_numeric($amount)) {
            $response['status'] = false;
            $response['message'] = "This {$attr} must be integer.";
        }

        if ($amount <= 0) {
            if ($response['status'] == false) {
                return (object)$response;
            } else {
                $response['status'] = false;
                $response['message'] = "This {$attr} negative amount not allow.";
            }
        }

        $replaceValue = str_replace('.', '', $amount);
        if (strlen($replaceValue) > 12) {
            if ($response['status'] == false) {
                return (object)$response;
            } else {
                $response['status'] = false;
                $response['message'] = "This {$attr} length can't be greater than 12 digit.";
            }
        }

        if (!preg_match("/^\d{1,10}(\.\d{1,2})?$/", $amount)) {
            if ($response['status'] == false) {
                return (object)$response;
            } else {
                $response['status'] = false;
                $response['message'] = "This {$attr} amount provide invalid.";
            }
        }

        return (object)$response;
    }

    public static function currencyAmountFormat($amount): string
    {
        self::init();
        if (self::$CURRENCY_POSITION == CurrencyPosition::RIGHT) {
            return self::$CURRENCY_SYMBOL . number_format($amount, self::$CURRENCY_DECIMAL_POINT, '.', '');
        }
        return number_format($amount, self::$CURRENCY_DECIMAL_POINT, '.', '') . self::$CURRENCY_SYMBOL;
    }

    public static function flatAmountFormat($amount): string
    {
        self::init();
        return number_format($amount, self::$CURRENCY_DECIMAL_POINT, '.', '');
    }

    public static function convertAmountFormat($amount): float
    {
        self::init();
        return (float)number_format($amount, self::$CURRENCY_DECIMAL_POINT, '.', '');
    }

    public static function fcmDataBind($request)
    {
        $cdn = public_path("firebase-cdn.txt");
        $textContent = public_path("firebase-content.txt");
        $file = public_path("firebase-messaging-sw.js");
        $content = 'let config = {
        apiKey: "' . $request->notification_fcm_api_key . '",
        authDomain: "' . $request->notification_fcm_auth_domain . '",
        projectId: "' . $request->notification_fcm_project_id . '",
        storageBucket: "' . $request->notification_fcm_storage_bucket . '",
        messagingSenderId: "' . $request->notification_fcm_messaging_sender_id . '",
        appId: "' . $request->notification_fcm_app_id . '",
        measurementId: "' . $request->notification_fcm_measurement_id . '",' . "\n" . ' };' . "\n";
        File::put($file, File::get($cdn) . $content . File::get($textContent));
    }

    public static function defaultPermission($permissions)
    {
        $defaultPermission = (object)[];
        if (count($permissions)) {
            foreach ($permissions as $permission) {
                if ($permission->access) {
                    $defaultPermission = $permission;
                    break;
                }
            }
        }
        return $defaultPermission;
    }

    public static function domain($input)
    {
        $input = trim($input, '/');
        if (!preg_match('#^http(s)?://#', $input)) {
            $input = 'http://' . $input;
        }
        $urlParts = parse_url($input);

        $link = '';
        if (isset($urlParts['port'])) {
            $link .= ':' . $urlParts['port'];
        }

        if (isset($urlParts['path'])) {
            $link .= $urlParts['path'];
        }

        return preg_replace('/^www\./', '', ($urlParts['host'] . $link));
    }

    public static function licenseApiResponse($response)
    {
        $header      = explode(';', $response->getHeader('Content-Type')[0]);
        $contentType = $header[0];
        if ($contentType == 'application/json') {
            $contents = $response->getBody()->getContents();
            $data     = json_decode($contents);
            if (json_last_error() == JSON_ERROR_NONE) {
                return $data;
            }
            return $contents;
        }

        return ['status' => false, 'message' => 'data not found'];
    }


    public static function deleteDir($dirPath): void
    {
        if (!is_dir($dirPath)) {
            throw new InvalidArgumentException("$dirPath must be a directory");
        }
        if (substr($dirPath, strlen($dirPath) - 1, 1) != '/') {
            $dirPath .= '/';
        }
        $files = glob($dirPath . '*', GLOB_MARK);
        foreach ($files as $file) {
            if (is_dir($file)) {
                self::deleteDir($file);
            } else {
                unlink($file);
            }
        }
        rmdir($dirPath);
    }
}
