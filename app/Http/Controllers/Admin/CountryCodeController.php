<?php

namespace App\Http\Controllers\Admin;

use App\Models\Country;
use Exception;
use Illuminate\Support\Facades\Log;
use League\ISO3166\ISO3166;
use function SergeYakovlev\CountryFlagEmoji\country_flag_emoji;
use Brick\PhoneNumber\PhoneNumber;

//use PragmaRX\Countries\Package\Countries;

class CountryCodeController extends AdminController
{

//    /**
//     * @throws Exception
//     */
//    public function list(): array
//    {
//        try {
//            $countryArray = [];
//            $countries    = Countries::all();
//            foreach ($countries as $key => $country) {
//                $countryArray[] = (object)[
//                    'country_code' => $key,
//                    'country_name' => $country['admin'] . ' (' . $key . ')',
//                ];
//            }
//            return ['data' => $countryArray];
//        } catch (Exception $exception) {
//            Log::info($exception->getMessage());
//            throw new Exception($exception->getMessage(), 422);
//        }
//    }
//
//    /**
//     * @throws Exception
//     */
//    public function show($country)
//    {
//        try {
//            // Si country es numérico, se busca por cod_country: ejemplo 782
//            if (is_numeric($country)) {
//                $country = (int)$country;
//                $_country = Country::where('cod_country', $country)->first();
//                if ($_country === null) {
//                    throw new Exception('Country not found', 404);
//                }
//                return Countries::where('cca3', $_country->iso3)->first();
//            }
//
//            // Si country es string, se busca por iso3: ejemplo ESP
//            return Countries::where('cca3', $country)->first();
//        } catch (Exception $exception) {
//            Log::error($exception->getMessage());
//            throw new Exception($exception->getMessage(), $exception->getCode());
//        }
//    }

    public function index()
    {
        try {
            $countryArray = [];
//            $countries = (new ISO3166())->all();
            $countries_db = Country::all();
            foreach ($countries_db as $country) {
                $countryArray[] = $this->resource((new ISO3166())->alpha3($country->iso3), $country);
            }

//            foreach ($countries as $key => $country) {
//                $countryArray[] = (object)[
//                    'country_code' => $key,
//                    'country_name' => $country['admin'] . ' (' . $key . ')',
//                ];
//            }
            return ['data' => $countryArray];
        } catch (Exception $exception) {
            Log::info($exception->getMessage());
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show($country)
    {
        try {
            // Si country es numérico, se busca por cod_country: ejemplo 782
            $cod = null;
            $country_db = null;
            if (is_numeric($country)) {
                $country = (int)$country;
                $country_db = Country::where('cod_country', $country)->first();
                if ($country_db === null) {
                    throw new Exception('Country not found', 404);
                }
                $cod = (new ISO3166())->alpha3($country_db->iso3);
            }

            // Si country es string, se busca por iso3: ejemplo ESP
            if ($cod === null) {
                $cod = (new ISO3166())->alpha3($country);
                $country_db = Country::where('iso3', $country)->first();
            }

            return ['data' => $this->resource($cod, $country_db)];

        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }


    private function resource(array $cod, Country $country): array
    {
        $flag = country_flag_emoji($cod['alpha2']);
        $calling_code = "";

        try {
            $calling_code = PhoneNumber::getExampleNumber($cod['alpha2'])->getCountryCode();
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
        }
        return [
            'alpha2' => $cod['alpha2'],
            'alpha3' => $cod['alpha3'],
            'calling_code' => "+$calling_code",
            'flag' => $flag,
            'name_es' => $country->name_es,
            'name_native' => $country->name_native,
            'name_en' => $country->name_en,
            'cod_country' => $country->cod_country,
            'country_name' => $country->name_es . ' (' . $cod['alpha3'] . ')',
        ];
    }
}
