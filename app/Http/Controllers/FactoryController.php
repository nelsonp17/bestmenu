<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\CompanyTypeRestaurant;
use App\Models\Customer;
use App\Models\DiningTable;
use App\Models\Item;
use App\Models\ItemAddon;
use App\Models\ItemAttribute;
use App\Models\ItemExtra;
use App\Models\ItemVariation;
use App\Models\LetterSection;
use App\Models\MenuFood;
use App\Models\MenuFoodDessert;
use App\Models\MenuFoodDrink;
use App\Models\MenuFoodMain;
use App\Models\MenuFoodSalad;
use App\Models\MenuFoodStarter;
use App\Models\Mobile\Restaurant;
use App\Models\Offer;
use App\Models\Stool;
use App\Models\Tax;
use App\Models\UserCustomer;
use App\Models\Zone;
use App\Models\ZoneStool;

class FactoryController extends Controller
{
    public static function tenant(): void
    {
        $company = tenancy()->tenant->tenancyCompany->company;
        tenancy()->central(function (){
            $userCustomer = UserCustomer::all();
            if(count($userCustomer) == 0){
                UserCustomer::factory()->count(50)->create();
            }
        });
        self::companyTypeRestaurant();
        self::customer();
        self::diningTable();
        self::stool();
        self::itemAttribute();
        self::item();
        self::menuFood();
        self::offer();
        self::zone();
        self::zoneStool();

        $mobileRestaurant = Restaurant::find($company->id);

        $controller = new SyncController();
        Item::all()->each(fn($model) => $controller->syncItem($model, $mobileRestaurant));
        MenuFood::all()->each(fn($model) => $controller->syncMenu($model, $mobileRestaurant));
    }

    public static function branch($branch_id): void
    {

        self::itemAttribute($branch_id);
        self::zone($branch_id);
        self::zoneStool($branch_id);

    }


//    public static function address(): void
//    {
//        Address::factory()->count(10)->create();
//    }


//    public static function branch(): void
//    {
//        Branch::factory()->count(10)->create();
//    }

//    public static function businessDay(): void
//    {
//        BusinessDay::factory()->count(10)->create();
//    }

//    public static function closingDays(): void
//    {
//        ClosingDays::factory()->count(10)->create();
//    }

    public static function companyTypeRestaurant(): void
    {
        CompanyTypeRestaurant::factory()->count(2)->create();
    }

    public static function customer(): void
    {
        Customer::factory()->count(10)->create();
    }

    public static function diningTable(): void
    {
        DiningTable::factory()->count(5)->create();
    }
    public static function stool(): void
    {
        Stool::factory()->count(5)->create();
    }

    public static function item($branch_id = 0): void
    {
        if($branch_id > 0){
            Item::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        Item::factory()->count(100)->create();
    }

    public static function itemAddon($branch_id = 0): void
    {
        if($branch_id > 0){
            ItemAddon::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        ItemAddon::factory()->count(50)->create();
    }

    public static function itemAttribute($branch_id = 0): void
    {
        if($branch_id > 0){
            ItemAttribute::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        ItemAttribute::factory()->count(200)->create();
    }

    public static function itemExtra($branch_id = 0): void
    {
        if($branch_id > 0){
            ItemExtra::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        ItemExtra::factory()->count(50)->create();
    }

    public static function itemVariation($branch_id = 0): void
    {
        if($branch_id > 0){
            ItemVariation::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        ItemVariation::factory()->count(50)->create();
    }

    public static function letterSection($branch_id = 0): void
    {
        if($branch_id > 0){
            LetterSection::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        LetterSection::factory()->count(50)->create();
    }

    public static function menuFood($branch_id = 0): void
    {
        if($branch_id > 0){
            MenuFood::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        MenuFood::factory()->count(100)->create();
    }

    public static function menuFoodDessert($branch_id = 0): void
    {
        if($branch_id > 0){
            MenuFoodDessert::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        MenuFoodDessert::factory()->count(50)->create();
    }

    public static function menuFoodDrink($branch_id = 0): void
    {
        if($branch_id > 0){
            MenuFoodDrink::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        MenuFoodDrink::factory()->count(50)->create();
    }

    public static function menuFoodMain($branch_id = 0): void
    {
        if($branch_id > 0){
            MenuFoodMain::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        MenuFoodMain::factory()->count(50)->create();
    }

    public static function menuFoodSalad($branch_id = 0): void
    {
        if($branch_id > 0){
            MenuFoodSalad::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        MenuFoodSalad::factory()->count(50)->create();
    }

    public static function menuFoodStarter($branch_id = 0): void
    {
        if($branch_id > 0){
            MenuFoodStarter::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        MenuFoodStarter::factory()->count(50)->create();
    }

    public static function offer($branch_id = 0): void
    {
        if($branch_id > 0){
            Offer::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        Offer::factory()->count(20)->create();
    }


//    public static function openingHour() : void
//    {
//        OpeningHour::factory()->count(10)->create();
//    }

//    public static function reserve() : void
//    {
//        Reserve::factory()->count(10)->create();
//    }
//
//    public static function reservationHour() : void
//    {
//        ReservationHour::factory()->count(10)->create();
//    }

    public static function tax($branch_id = 0): void
    {
        if($branch_id > 0){
            Tax::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        Tax::factory()->count(10)->create();
    }

    public static function zone($branch_id = 0): void
    {
        if($branch_id > 0){
            Zone::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        Zone::factory()->count(10)->create();
    }
    public static function zoneStool($branch_id = 0): void
    {
        if($branch_id > 0){
            ZoneStool::factory(['branch_id' => $branch_id])->count(2)->create();
            return;
        }
        ZoneStool::factory()->count(10)->create();
    }
}

