<?php

namespace Tests\Unit;

use App\Http\Controllers\FactoryController;
use App\Models\Address;
use App\Models\App;
use App\Models\AppVersion;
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
use App\Models\Offer;
use App\Models\OpeningHour;
use App\Models\ProductBranch;
use App\Models\ReservationHour;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\UserCustomer;
use App\Models\Zone;
use Tests\TestCase;

class FactoryTest extends TestCase
{

    /** @test */
    public function branch_test(): void
    {
        $id = "26ca81a8-c5f2-4ab7-8c33-98dc98cf6233";
        $tenant = Tenant::find($id);
        $branch_id = 2;

        $tenant->run(function () use ($branch_id) {
            FactoryController::branch($branch_id);
        });

    }

    /** @test */
    public function app_test(): void
    {
        $app = App::factory()->create();
        $this->assertNotNull($app);
        $this->assertInstanceOf(App::class, $app);
        $this->assertIsInt($app->id);
    }

    /** @test */
    public function app_version_test(): void
    {
        $app = AppVersion::factory()->count(20)->create();
        $this->assertNotNull($app);
    }

    /** @test */
    public function login_test()
    {
        $tenant = Tenant::first();

        $sucursales = $tenant->run(function(){
            $usuario = TenantUser::where('email', 'personal1@gmail.com')->first();

            print_r($usuario->branches);
            return $usuario->branches;
        });

        $this->assertNotNull($sucursales);
    }

    /** @test */
    public function address_factory_test(): void
    {
        $tenant = Tenant::first();
        $address = $tenant->run(function () {
            return Address::factory()->create();
        });
        $this->assertNotNull($address);
        $this->assertInstanceOf(Address::class, $address);
        $this->assertIsInt($address->id);
    }

    /** @test */
    public function branch_factory_test(): void
    {
        $tenant = Tenant::first();
        $branch = $tenant->run(function () {
            return Branch::factory()->count(28)->create();
        });
        $this->assertNotNull($branch);
        $this->assertInstanceOf(Branch::class, $branch);
        $this->assertIsInt($branch->id);
    }

    /** @test */
//    public function closing_days_factory_test(): void
//    {
//        $tenant = Tenant::first();
//        $closingDays = $tenant->run(function () {
//            return ClosingDays::factory()->create();
//        });
//        $this->assertNotNull($closingDays);
//        $this->assertInstanceOf(ClosingDays::class, $closingDays);
//        $this->assertIsInt($closingDays->id);
//    }


    /** @test */
    public function company_type_restaurant_factory_test(): void
    {
        $tenant = Tenant::first();
        $companyTypeRestaurant = $tenant->run(function () {
            return CompanyTypeRestaurant::factory()->create();
        });
        $this->assertNotNull($companyTypeRestaurant);
        $this->assertInstanceOf(CompanyTypeRestaurant::class, $companyTypeRestaurant);
        $this->assertIsInt($companyTypeRestaurant->id);
    }


    /** @test */
    public function customer_factory_test(): void
    {
        $tenant = Tenant::first();
        $customer = $tenant->run(function () {
            return Customer::factory()->create();
        });
        $this->assertNotNull($customer);
        $this->assertInstanceOf(Customer::class, $customer);
        $this->assertIsInt($customer->id);
    }
    /** @test */
    public function user_customer_factory_test(): void
    {
        $customer = UserCustomer::factory()->count(30000)->create();
        $this->assertNotNull($customer);
        $this->assertInstanceOf(UserCustomer::class, $customer);
        $this->assertIsInt($customer->id);
    }

    /** @test */
    public function dining_table_factory_test(): void
    {
        $tenant = Tenant::first();
        $diningTable = $tenant->run(function () {
            return DiningTable::factory()->count(30)->create();
        });
        $this->assertNotNull($diningTable);
        $this->assertInstanceOf(DiningTable::class, $diningTable);
        $this->assertIsInt($diningTable->id);
    }

    /** @test */
    public function item_factory_test(): void
    {
        $tenant = Tenant::first();
        $item = $tenant->run(function () {
            return Item::factory()->create();
        });
        $this->assertNotNull($item);
        $this->assertInstanceOf(Item::class, $item);
        $this->assertIsInt($item->id);
    }

    /** @test */
    public function item_addon_factory_test(): void
    {
        $tenant = Tenant::first();
        $itemAddon = $tenant->run(function () {
            return ItemAddon::factory()->create();
        });
        $this->assertNotNull($itemAddon);
        $this->assertInstanceOf(ItemAddon::class, $itemAddon);
        $this->assertIsInt($itemAddon->id);
    }

    /** @test */
    public function item_attribute_factory_test(): void
    {
        $tenant = Tenant::first();
        $itemAttribute = $tenant->run(function () {
            return ItemAttribute::factory()->count(20)->create();
        });
        $this->assertNotNull($itemAttribute);
        $this->assertInstanceOf(ItemAttribute::class, $itemAttribute);
        $this->assertIsInt($itemAttribute->id);
    }

    /** @test */
    public function item_extra_factory_test(): void
    {
        $tenant = Tenant::first();
        $itemExtra = $tenant->run(function () {
            return ItemExtra::factory()->create();
        });
        $this->assertNotNull($itemExtra);
        $this->assertInstanceOf(ItemExtra::class, $itemExtra);
        $this->assertIsInt($itemExtra->id);
    }

    /** @test */
    public function item_variation_factory_test(): void
    {
        $tenant = Tenant::first();
        $itemVariation = $tenant->run(function () {
            return ItemVariation::factory()->create();
        });
        $this->assertNotNull($itemVariation);
        $this->assertInstanceOf(ItemVariation::class, $itemVariation);
        $this->assertIsInt($itemVariation->id);
    }

    /** @test */
    public function letter_section_factory_test(): void
    {
        $tenant = Tenant::first();
        $letterSection = $tenant->run(function () {
            return LetterSection::factory()->create();
        });
        $this->assertNotNull($letterSection);
        $this->assertInstanceOf(LetterSection::class, $letterSection);
        $this->assertIsInt($letterSection->id);
    }

    /** @test */
    public function menu_food_factory_test(): void
    {
        $tenant = Tenant::first();
        $menuFood = $tenant->run(function () {
            $menuFood = MenuFood::factory()->create();
            return $menuFood;
        });
        $this->assertNotNull($menuFood);
        $this->assertInstanceOf(MenuFood::class, $menuFood);
        $this->assertIsInt($menuFood->id);
    }

    /** @test */
    public function menu_food_dessert_factory_test(): void
    {
        $tenant = Tenant::first();
        $menuFoodDessert = $tenant->run(function () {
            return MenuFoodDessert::factory()->create();
        });
        $this->assertNotNull($menuFoodDessert);
        $this->assertInstanceOf(MenuFoodDessert::class, $menuFoodDessert);
        $this->assertIsInt($menuFoodDessert->id);
    }

    /** @test */
    public function menu_food_drink_factory_test(): void
    {
        $tenant = Tenant::first();
        $menuFoodDrink = $tenant->run(function () {
            return MenuFoodDrink::factory()->create();
        });
        $this->assertNotNull($menuFoodDrink);
        $this->assertInstanceOf(MenuFoodDrink::class, $menuFoodDrink);
        $this->assertIsInt($menuFoodDrink->id);
    }

    /** @test */
    public function menu_food_main_factory_test(): void
    {
        $tenant = Tenant::first();
        $menuFoodMain = $tenant->run(function () {
            return MenuFoodMain::factory()->create();
        });
        $this->assertNotNull($menuFoodMain);
        $this->assertInstanceOf(MenuFoodMain::class, $menuFoodMain);
        $this->assertIsInt($menuFoodMain->id);
    }

    /** @test */
    public function menu_food_salad_factory_test(): void
    {
        $tenant = Tenant::first();
        $menuFoodSalad = $tenant->run(function () {
            return MenuFoodSalad::factory()->create();
        });
        $this->assertNotNull($menuFoodSalad);
        $this->assertInstanceOf(MenuFoodSalad::class, $menuFoodSalad);
        $this->assertIsInt($menuFoodSalad->id);
    }

    /** @test */
    public function menu_food_starter_factory_test(): void
    {
        $tenant = Tenant::first();
        $menuFoodStarter = $tenant->run(function () {
            return MenuFoodStarter::factory()->create();
        });
        $this->assertNotNull($menuFoodStarter);
        $this->assertInstanceOf(MenuFoodStarter::class, $menuFoodStarter);
        $this->assertIsInt($menuFoodStarter->id);
    }

    /** @test */
    public function offer_factory_test(): void
    {
        $tenant = Tenant::first();
        $offer = $tenant->run(function () {
            return Offer::factory()->create();
        });
        $this->assertNotNull($offer);
        $this->assertInstanceOf(Offer::class, $offer);
        $this->assertIsInt($offer->id);
    }

    /** @test */
//    public function offer_item_factory_test(): void
//    {
//        $tenant = Tenant::first();
//        $offerItem = $tenant->run(function () {
//            return OfferItem::factory()->create();
//        });
//        $this->assertNotNull($offerItem);
//        $this->assertInstanceOf(OfferItem::class, $offerItem);
//        $this->assertIsInt($offerItem->id);
//    }

//    /** @test */
//    public function offer_menu_food_factory_test(): void
//    {
//        $tenant = Tenant::first();
//        $offerMenuFood = $tenant->run(function () {
//            return OfferMenuFood::factory()->create();
//        });
//        $this->assertNotNull($offerMenuFood);
//        $this->assertInstanceOf(OfferMenuFood::class, $offerMenuFood);
//        $this->assertIsInt($offerMenuFood->id);
//    }

    /** @test */
    public function opening_hour_factory_test(): void
    {
        $tenant = Tenant::first();
        $openingHour = $tenant->run(function () {
            return OpeningHour::factory()->create();
        });
        $this->assertNotNull($openingHour);
        $this->assertInstanceOf(OpeningHour::class, $openingHour);
        $this->assertIsInt($openingHour->id);
    }

    /** @test */
//    public function order_factory_test(): void
//    {
//        $tenant = Tenant::first();
//        $order = $tenant->run(function () {
//            return Order::factory()->create();
//        });
//        $this->assertNotNull($order);
//        $this->assertInstanceOf(Order::class, $order);
//        $this->assertIsInt($order->id);
//    }

//    /** @test */
//    public function order_address_factory_test(): void
//    {
//        $tenant = Tenant::first();
//        $orderAddress = $tenant->run(function () {
//            return OrderAddress::factory()->create();
//        });
//        $this->assertNotNull($orderAddress);
//        $this->assertInstanceOf(OrderAddress::class, $orderAddress);
//        $this->assertIsInt($orderAddress->id);
//    }

//    /** @test */
//    public function order_item_factory_test(): void
//    {
//        $tenant = Tenant::first();
//        $orderItem = $tenant->run(function () {
//            return OrderItem::factory()->create();
//        });
//        $this->assertNotNull($orderItem);
//        $this->assertInstanceOf(OrderItem::class, $orderItem);
//        $this->assertIsInt($orderItem->id);
//    }

//    /** @test */
//    public function order_menu_food_factory_test(): void
//    {
//        $tenant = Tenant::first();
//        $orderMenuFood = $tenant->run(function () {
//            return OrderMenuFood::factory()->create();
//        });
//        $this->assertNotNull($orderMenuFood);
//        $this->assertInstanceOf(OrderMenuFood::class, $orderMenuFood);
//        $this->assertIsInt($orderMenuFood->id);
//    }


    /** @test */
    public function product_branch_factory_test(): void
    {
        $tenant = Tenant::first();
        $productBranch = $tenant->run(function () {
            return ProductBranch::factory()->create();
        });
        $this->assertNotNull($productBranch);
        $this->assertInstanceOf(ProductBranch::class, $productBranch);
    }

    /** @test */
    public function reservation_hour_factory_test(): void
    {
        $tenant = Tenant::first();
        $reservationHour = $tenant->run(function () {
            return ReservationHour::factory()->create();
        });
        $this->assertNotNull($reservationHour);
        $this->assertInstanceOf(ReservationHour::class, $reservationHour);
        $this->assertIsInt($reservationHour->id);
    }

    /** @test */
    public function zone_factory_test(): void
    {
        $tenant = Tenant::first();
        $zone = $tenant->run(function () {
            return Zone::factory()->create();
        });
        $this->assertNotNull($zone);
        $this->assertInstanceOf(Zone::class, $zone);
        $this->assertIsInt($zone->id);
    }
}
