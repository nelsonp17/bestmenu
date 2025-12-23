<?php

namespace Tests\Feature;

use App\Http\Controllers\SettingController;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SettingControllerTest extends TestCase
{
    /**
     * A basic feature Test example.
     */
    public function test_set_and_get(): void
    {
        // Set a setting
        SettingController::set('test_group', 'test_key', 'test_value');

        // Get the setting
        $value = SettingController::get('test_group', 'test_key');

        // Assert the value is correct
        $this->assertEquals('test_value', $value);
    }

    public function testAll()
    {
        // Set multiple settings
        SettingController::set('test_group', 'key1', 'value1');
        SettingController::set('test_group', 'key2', 'value2');

        // Get all settings in the group
        $settings = SettingController::all('test_group');

        print_r($settings);

        // Assert the values are correct
        $this->assertEquals([
            'key1' => 'value1',
            'key2' => 'value2'
        ], $settings);
    }

    public function testSetGroup()
    {
        // Set a group of settings
        SettingController::setGroup('test_group', ['key1' => 'value1', 'key2' => 'nuevo valor']);

        // Get all settings in the group
        $settings = SettingController::all('test_group');

        // Assert the values are correct
        $this->assertEquals(['key1' => 'value1', 'key2' => 'nuevo valor'], $settings);
    }

    public function testLoadData()
    {
        $site = [
            'site_date_format' => 'd-m-Y',
            'site_time_format' => 'h:i A',
            'site_default_timezone' => 'Asia/Dhaka',
            'site_default_branch' => 1,
            'site_default_currency' => 1,
            'site_default_currency_symbol' => '$',
            'site_currency_position' => 5,
            'site_digit_after_decimal_point' => '2',
            'site_google_map_key' => '',
            'site_copyright' => '',
            'site_app_debug' => 10,
            'site_auto_update' => 10,
        ];

        $siteAdmin = [
            'site_email_verification' => 5,
            'site_phone_verification' => 10,
            'site_default_language' => 1,
            'site_language_switch' => 5,
            'site_online_payment_gateway' => 10,
            'site_default_sms_gateway' => 0,
        ];

//        $companyCurrent = [
//            'company' => [
//                'id' => 1,
//                'name' => 'FoodScan - QrCode Restaurant Menu Maker and Contactless Menu Ordering system',
//                'email' => 'info@inilabs.net',
//                'nif' => '12345678A',
//                'website' => 'https://foodscan.xyz',
//                'phone' => '+13333846282',
//                'zip_code' => 1216,
//                'address' => 'House : 25, Road No: 2, Block A, Mirpur-1, Dhaka 1216',
//                'cod_state' => 15441,
//                'cod_country' => 782,
//                'city_id' => 120476,
//                'active' => true,
//                'created_at' => '2025-03-19T02:23:15.000000Z',
//                'updated_at' => '2025-03-19T02:23:15.000000Z',
//            ]
//        ];

        $orderSetup = [
            'order_setup_food_preparation_time' => '30',
            'order_setup_schedule_order_slot_duration' => '30',
            'order_setup_takeaway' => 5,
            'order_setup_delivery' => 5,
            'order_setup_free_delivery_kilometer' => '2',
            'order_setup_basic_delivery_charge' => '1',
            'order_setup_charge_per_kilo' => '1',
        ];

        $otp = [
            'otp_type' => '5',
            'otp_digit_limit' => '4',
            'otp_expire_time' => '10',
        ];

        $data = [
            'theme_logo' => '',
            'theme_favicon_logo' => '',
            'theme_footer_logo' => '',
        ];

        SettingController::setGroup('site', $site);
        SettingController::setGroup('site_admin', $siteAdmin);
        SettingController::setGroup('order_setup', $orderSetup);
        SettingController::setGroup('otp', $otp);
        SettingController::setGroup('theme', $data);

    }
}
