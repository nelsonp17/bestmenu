<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\CompanyTypeRestaurant;
use App\Models\DiningTable;
use App\Models\Item;
use App\Models\LetterSection;
use App\Models\LetterSectionItem;
use App\Models\MenuFood;
use App\Models\MenuFoodDrinkInclude;
use App\Models\MenuFoodStarterInclude;
use App\Models\MethodPayment;
use App\Models\Mobile\Config;
use App\Models\Mobile\MenuFoodDessert;
use App\Models\Mobile\MenuFoodDrink;
use App\Models\Mobile\MenuFoodMain;
use App\Models\Mobile\MenuFoodSalad;
use App\Models\Mobile\MenuFoodStarter;
use App\Models\Mobile\Restaurant as MobileRestaurant;
use App\Models\Mobile\TypeRestaurant;
use App\Models\Offer;
use App\Models\ProductBranch;
use App\Models\SiteAdmin;
use App\Models\Stool;
use App\Models\Tenant;
use App\Models\Zone;
use App\Models\ZoneStool;
use Illuminate\Support\Facades\Log;

class SyncController extends Controller
{
    /**
     * Run a full synchronization for a specific tenant by its ID.
     * This method orchestrates the sync process for all tenant-related models.
     *
     * @param Tenant $tenant
     * @return void
     */
    public function syncAllForTenant(Tenant $tenant): void
    {
        Log::info("Starting full sync for tenant {$tenant->id}...");
        // Run all synchronization logic within the context of the specified tenant
        $tenant->run(function ($tenant) {
            // Get the mobile restaurant once to avoid repeated queries inside each sync method
            $mobileRestaurant = $this->getMobileRestaurant($tenant);

            if ($mobileRestaurant != null) {
                // Sync entities in an order that respects dependencies
                Branch::all()->each(fn($model) => $this->syncBranch($model, $mobileRestaurant));
                Zone::all()->each(fn($model) => $this->syncZone($model, $mobileRestaurant));
                ZoneStool::all()->each(fn($model) => $this->syncZoneStool($model, $mobileRestaurant));
                Item::all()->each(fn($model) => $this->syncItem($model, $mobileRestaurant));
                MenuFood::all()->each(fn($model) => $this->syncMenu($model, $mobileRestaurant));
                LetterSection::all()->each(fn($model) => $this->syncLetterSection($model, $mobileRestaurant));
                CompanyTypeRestaurant::all()->each(fn($model) => $this->syncCompanyTypeRestaurant($model, $mobileRestaurant));
                Offer::all()->each(fn($model) => $this->syncOffer($model, $mobileRestaurant));
                ProductBranch::all()->each(fn($model) => $this->syncProductBranch($model, $mobileRestaurant));
                SiteAdmin::all()->each(fn($model) => $this->syncSiteAdmin($model, $mobileRestaurant));
            }
        });

        Log::info("Full sync for tenant {$tenant->id} completed successfully.");
    }

    /**
     * Get the corresponding Restaurant in the mobile database for the current tenant.
     *
     * @param null $tenant
     * @return MobileRestaurant|null
     */
    public function getMobileRestaurant($tenant = null): MobileRestaurant|null
    {
        if ($tenant == null) {
            $tenant = tenancy()->tenant;
        }
        $company = $tenant->tenancyCompany->company;
        // Consider a more specific query if multiple subscriptions are possible, e.g., ->where('is_active', true)->first()
        $subscription = $company->subscriptions->first();

        $is_active = $subscription->is_active;
        //        $is_active = false;

        $restaurant = MobileRestaurant::find($company->id);
        $array = [
            'tenant_id' => $tenant->id,
            'id' => $company->id,
            'name' => $company->name,
            'email' => $company->email,
            'nif' => $company->nif,
            'website' => $company->website,
            'phone' => $company->phone,
            'address' => $company->address,
            'zip_code' => $company->zip_code,
            'cod_state' => $company->cod_state,
            'cod_country' => $company->cod_country,
            'city_id' => $company->city_id,
            'deleted_at' => $is_active ? $company->deleted_at : now(),
            'is_active' => $is_active,
        ];
        if (!$restaurant) {
            if (!$is_active) {
                return null;
            } else {
                return MobileRestaurant::create($array);
            }
        } else {

            if (!$is_active) {
                $restaurant->forceDelete();
                return null;
            } else {
                $restaurant->update($array);
            }
        }

        return $restaurant;
    }

    /**
     * Sync a Branch.
     *
     * @param Branch $branch
     * @param null $restaurant
     * @return \App\Models\Mobile\Branch
     */
    public function syncBranch(Branch $branch, MobileRestaurant $restaurant = null): \App\Models\Mobile\Branch
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }

        $array = $branch->toArray();
        $array['id'] = $branch->id;
        $array['restaurant_id'] = $restaurant->id;

        $mobileBranch = \App\Models\Mobile\Branch::find($branch->id);
        if (!$mobileBranch) {
            $mobileBranch = \App\Models\Mobile\Branch::create($array);
        } else {
            $mobileBranch->update($array);
        }

        return $mobileBranch;
    }

    /**
     * Delete a Branch from the mobile database.
     *
     * @param int $branchId
     * @return void
     */
    public function deleteBranch($branchId): void
    {
        \App\Models\Mobile\Branch::where('id', $branchId)->delete();
    }

    /**
     * Delete a Zone and its DiningTables from the mobile database.
     *
     * @param int $zoneId
     * @return void
     */
    public function deleteZone($zoneId): void
    {
        // Delete the zone itself
        \App\Models\Mobile\Zone::where('id', $zoneId)->delete();
    }

    /**
     * Sync a Zone and its DiningTables.
     *
     * @param Zone $zone
     * @param null $restaurant
     * @return \App\Models\Mobile\Zone
     */
    public function syncZone(Zone $zone, MobileRestaurant $restaurant = null): \App\Models\Mobile\Zone
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $mobileBranch = \App\Models\Mobile\Branch::findOrFail($zone->branch_id);

//        $mobileZone = \App\Models\Mobile\Zone::findOrFail($zone->id);
        $array = [
            'restaurant_id' => $restaurant->id,
            'branch_id' => $mobileBranch->id,
            'name' => $zone->name,
            'description' => $zone->description,
            'status' => $zone->status,
            'deleted_at' => $zone->deleted_at,
        ];
         // Si no la encuentra, la crea con ['id' => $zone->id] + $attributes.
        $mobileZone = \App\Models\Mobile\Zone::updateOrCreate(
            ['id' => $zone->id], // Clave única para buscar
            $array // Valores para actualizar o crear
        );
//        if (!$mobileZone) {
//            $mobileZone = \App\Models\Mobile\Zone::create($array);
//        } else {
//            $mobileZone->update($array);
//        }

        // Sync related dining tables
        foreach ($zone->diningTables as $diningTable) {
            $this->syncDiningTable($diningTable, $restaurant);
        }

        return $mobileZone;
    }

    /**
     * Sync a DiningTable.
     *
     * @param DiningTable $diningTable
     * @param null $restaurant
     * @return \App\Models\Mobile\DiningTable|null
     */
    public function syncDiningTable(DiningTable $diningTable, MobileRestaurant $restaurant = null): ?\App\Models\Mobile\DiningTable
    {
        $diningTable->loadMissing('zone'); // Aseguramos que la relación con la zona esté cargada
        if (!$diningTable->zone) {
            // No se puede sincronizar una mesa sin zona.
            return null;
        }

        // Obtenemos la sucursal a través de la zona de la mesa
        $mobileDiningTable = \App\Models\Mobile\DiningTable::find($diningTable->id);
        $array = [
            'id' => $diningTable->id,
            'zone_id' => $diningTable->zone_id,
            'table_number' => $diningTable->table_number,
            'status' => $diningTable->status,
            'description' => $diningTable->description,
            'maximum_capacity' => $diningTable->maximum_capacity,
            'minimum_capacity' => $diningTable->minimum_capacity,
            'join' => $diningTable->join,
            'deleted_at' => $diningTable->deleted_at,
        ];
        if (!$mobileDiningTable) {
            $mobileDiningTable = \App\Models\Mobile\DiningTable::create($array);
        } else {
            $mobileDiningTable->update($array);
        }

        // creamos el estatus para esta mesa
        \App\Models\Mobile\TableStatuses::create([
            'dining_table_id' => $mobileDiningTable->id,
        ]);

        return $mobileDiningTable;
    }

    /**
     * Delete a DiningTable from the mobile database.
     *
     * @param int $diningTableId
     * @return void
     */
    public function deleteDiningTable($diningTableId): void
    {
        \App\Models\Mobile\DiningTable::where('id', $diningTableId)->delete();
    }

    /**
     * Delete an Item from the mobile database.
     *
     * @param int $itemId
     * @return void
     */
    public function deleteItem($itemId): void
    {
        \App\Models\Mobile\Item::where('id', $itemId)->delete();
    }

    /**
     * Sync an Item.
     * Note: This assumes 'tax', 'offer', 'addons', etc. are stored as JSON.
     *
     * @param Item $item
     * @param null $restaurant
     * @return \App\Models\Mobile\Item
     */
    public function syncItem(Item $item, MobileRestaurant $restaurant = null): \App\Models\Mobile\Item
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $item->load('variations.itemAttribute', 'extras', 'addons.addonItem', 'tax', 'offer');

        $mobileItem = \App\Models\Mobile\Item::find($item->id);
        $array = [
            'restaurant_id' => $restaurant->id,
            'id' => $item->id,
            'tax_id' => $item->tax_id,
            'name' => $item->name,
            'slug' => $item->slug,
            'caution' => $item->caution,
            'description' => $item->description,
            'price' => $item->price,
            'status' => $item->status,
            'order' => $item->order ?? 1,
            'is_featured' => $item->is_featured ?? 0,
            'food_prep' => $item->food_prep,
            'prepared_by' => $item->prepared_by,
            'is_main_image' => $item->is_main_image ?? false,
            'deleted_at' => $item->deleted_at,
            'tax' => $item->tax,
            'item' => $item,
            'offer' => $item->offer,
            'addons' => $item->addons,
            'extras' => $item->extras,
            'variations' => $item->variations,
            'image' => $item->thumb,
            'thumb' => $item->thumb,
        ];
        if (!$mobileItem) {
            $mobileItem = \App\Models\Mobile\Item::create($array);
        } else {
            $mobileItem->update($array);
        }

        return $mobileItem;
    }

    /**
     * Sync a Menu.
     *
     * @param MenuFood $menu
     * @param null $restaurant
     * @return \App\Models\Mobile\Menu
     */
    public function syncMenu(MenuFood $menu, MobileRestaurant $restaurant = null): \App\Models\Mobile\Menu
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $relations = ['desserts', 'drinks', 'salads', 'mains', 'starters'];
        $relationsWithItemsCount = collect($relations)
            ->filter(fn($relation) => $menu->{$relation}->isNotEmpty())
            ->count();

        $is_full = $relationsWithItemsCount >= 2;

        $mobileMenu = \App\Models\Mobile\Menu::find($menu->id);
        $array = [
            'restaurant_id' => $restaurant->id,
            'id' => $menu->id,
            'tax_id' => $menu->tax_id,
            'name' => $menu->name,
            'slug' => $menu->slug,
            'caution' => $menu->caution,
            'description' => $menu->description,
            'price' => $menu->price,
            'status' => $menu->status ?? 5,
            'order' => $menu->order ?? 1,
            'food_prep' => $menu->food_prep ?? 5,
            'prepared_by' => $menu->prepared_by,
            'is_main_image' => $menu->is_main_image ?? false,
            'is_featured' => $menu->is_featured ?? 0,
            'deleted_at' => $menu->deleted_at,
            'is_full' => $is_full,
            'image' => $menu->thumb,
        ];
        if (!$mobileMenu) {
            $mobileMenu = \App\Models\Mobile\Menu::create($array);
        } else {
            $mobileMenu->update($array);
        }

        // Sync menu items
        $this->syncMenuItems(MenuFoodDessert::class, $menu->desserts, $restaurant->id, $menu->id);
        $this->syncMenuItems(MenuFoodDrink::class, $menu->drinks, $restaurant->id, $menu->id);
        $this->syncMenuItems(MenuFoodMain::class, $menu->mains, $restaurant->id, $menu->id);
        $this->syncMenuItems(MenuFoodStarter::class, $menu->starters, $restaurant->id, $menu->id);
        $this->syncMenuItems(MenuFoodSalad::class, $menu->salads, $restaurant->id, $menu->id);

//        $attributes = [
//            'restaurant_id' => $restaurant->id,
//            'menu_id' => $mobileMenu->id,
//            'status' => $mobileMenu->status,
//            'food_prep' => $mobileMenu->food_prep,
//            'prepared_by' => $mobileMenu->prepared_by,
//        ];
//
//
//        foreach ($menu->desserts as $item) {
//            $attributes['name'] = $item->name;
//            $attributes['id'] = $item->id;
//
//            Log::info("item_id: " .$item->id);
//            Log::info("mobileMenuId: " .$restaurant->id);
//            Log::info("restaurant_id: " . $mobileMenu->id);
//            // Use item's primary key for unique identification within the menu context
//            $result = MenuFoodDessert::find($item->id);
//            if (!$result) {
//                MenuFoodDessert::create($attributes);
//            }else{
//                $result->update($attributes);
//            }
//
//        }
//        foreach ($menu->drinks as $item) {
//            $attributes['name'] = $item->name;
//            $attributes['id'] = $item->id;
//
//            Log::info("item_id: " .$item->id);
//            Log::info("mobileMenuId: " .$restaurant->id);
//            Log::info("restaurant_id: " . $mobileMenu->id);
//            // Use item's primary key for unique identification within the menu context
//            $result = MenuFoodDrink::find($item->id);
//            if (!$result) {
//                MenuFoodDrink::create($attributes);
//            }else{
//                $result->update($attributes);
//            }
//
//        }
//        foreach ($menu->mains as $item) {
//            $attributes['name'] = $item->name;
//            $attributes['id'] = $item->id;
//
//            Log::info("item_id: " .$item->id);
//            Log::info("mobileMenuId: " .$restaurant->id);
//            Log::info("restaurant_id: " . $mobileMenu->id);
//            // Use item's primary key for unique identification within the menu context
//            $result = MenuFoodMain::find($item->id);
//            if (!$result) {
//                MenuFoodMain::create($attributes);
//            }else{
//                $result->update($attributes);
//            }
//
//        }
//        foreach ($menu->starters as $item) {
//            $attributes['name'] = $item->name;
//            $attributes['id'] = $item->id;
//
//            Log::info("item_id: " .$item->id);
//            Log::info("mobileMenuId: " .$restaurant->id);
//            Log::info("restaurant_id: " . $mobileMenu->id);
//            // Use item's primary key for unique identification within the menu context
//            $result = MenuFoodStarter::find($item->id);
//            if (!$result) {
//                MenuFoodStarter::create($attributes);
//            }else{
//                $result->update($attributes);
//            }
//
//        }
//        foreach ($menu->salads as $item) {
//            $attributes['name'] = $item->name;
//            $attributes['id'] = $item->id;
//
//            Log::info("item_id: " .$item->id);
//            Log::info("mobileMenuId: " .$restaurant->id);
//            Log::info("restaurant_id: " . $mobileMenu->id);
//            // Use item's primary key for unique identification within the menu context
//            $result = MenuFoodSalad::find($item->id);
//            if (!$result) {
//                MenuFoodSalad::create($attributes);
//            }else{
//                $result->update($attributes);
//            }
//
//        }

        // Accede a la relación como una propiedad y usa el operador null-safe
        $id = $menu->includeDrink?->id ?? null;
        if ($id != null) {
            $drinkInclude = \App\Models\Mobile\MenuFoodDrinkInclude::find($id);
            if (!$drinkInclude) {
                $drinkInclude = \App\Models\Mobile\MenuFoodDrinkInclude::create([
                    'menu_id' => $menu->id,
                    'include' => $menu->includeDrink?->include ?? 0,
                    'id' => $menu->includeDrink?->id,
                ]);
            } else {
                $drinkInclude->update([
                    'menu_id' => $menu->id,
                    'include' => $menu->includeDrink?->include ?? 0,
                ]);
            }
        }


        $id2 = $menu->includeStarter?->id ?? null;
        if ($id2 != null) {
            $starterInclude = \App\Models\Mobile\MenuFoodStarterInclude::find($id2);
            if (!$starterInclude) {
                $starterInclude = \App\Models\Mobile\MenuFoodStarterInclude::create([
                    'menu_id' => $menu->id,
                    'include' => $menu->includeStarter?->include ?? 0,
                    'id' => $menu->includeStarter?->id,
                ]);
            } else {
                $starterInclude->update([
                    'menu_id' => $menu->id,
                    'include' => $menu->includeStarter?->include ?? 0,
                ]);
            }
        }

        return $mobileMenu;
    }

    private function syncMenuItems($modelClass, $items, $restaurantId, $mobileMenuId): void
    {
        foreach ($items as $item) {
            $attributes = [
                'restaurant_id' => $restaurantId,
                'menu_id' => $mobileMenuId,
                'id' => $item->id,
                'name' => $item->name,
                'status' => $item->status,
                'food_prep' => $item->food_prep,
                'prepared_by' => $item->prepared_by,
                'price' => $item->price,
            ];
            //            Log::info("item_id: " .$item->id);
            //            Log::info("mobileMenuId: " .$mobileMenuId);
            //            Log::info("restaurant_id: " . $restaurantId);
            // Use item's primary key for unique identification within the menu context
            $result = $modelClass::find($item->id);
            if (!$result) {
                $modelClass::create($attributes);
            } else {
//                $result->name = $attributes["name"];
//                $result->status = $attributes["status"];
//                $result->food_prep = $attributes["food_prep"];
//                $result->prepared_by = $attributes["prepared_by"];
//                $result->price = $attributes["price"];
//                $result->update();
                $result->update($attributes);
            }
        }
    }

    /**
     * Delete a Menu from the mobile database.
     *
     * @param int $menuId
     * @return void
     */
    public function deleteMenu($menuId): void
    {
        \App\Models\Mobile\Menu::where('id', $menuId)->delete();
    }

    /**
     * Sync a ZoneStool and its Stools.
     *
     * @param ZoneStool $zoneStool
     * @param null $restaurant
     * @return \App\Models\Mobile\ZoneStool
     */
    public function syncZoneStool(ZoneStool $zoneStool, MobileRestaurant $restaurant = null): \App\Models\Mobile\ZoneStool
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $array = [
            'restaurant_id' => $restaurant->id,
            'branch_id' => $zoneStool->branch_id,
            'id' => $zoneStool->id,
            'name' => $zoneStool->name,
            'description' => $zoneStool->description,
            'status' => $zoneStool->status,
            'deleted_at' => $zoneStool->deleted_at,
        ];

        $mobileZoneStool = \App\Models\Mobile\ZoneStool::find($zoneStool->id);
        if (!$mobileZoneStool) {
            $mobileZoneStool = \App\Models\Mobile\ZoneStool::create($array);
        } else {
            $mobileZoneStool->update($array);
        }

        // Sync related stools
        foreach ($zoneStool->stool as $stool) {
            $this->syncStool($stool, $restaurant);
        }

        return $mobileZoneStool;
    }

    /**
     * Delete a ZoneStool and its Stools from the mobile database.
     *
     * @param int $zoneStoolId
     * @return void
     */
    public function deleteZoneStool($zoneStoolId): void
    {
        // Delete the zone itself
        \App\Models\Mobile\ZoneStool::where('id', $zoneStoolId)->delete();
    }

    /**
     * Sync a Stool.
     *
     * @param Stool $stool
     * @return \App\Models\Mobile\Stool|null
     */
    public function syncStool(Stool $stool, MobileRestaurant $restaurant = null): ?\App\Models\Mobile\Stool
    {
        $stool->loadMissing('zone'); // The relationship is named 'zone' in the Stool model
        if (!$stool->zone) {
            return null;
        }

        $array = [
            'id' => $stool->id,
            'zone_stool_id' => $stool->zone_stool_id,
            'table_number' => $stool->table_number,
            'status' => $stool->status,
            'description' => $stool->description,
            'maximum_capacity' => $stool->maximum_capacity,
            'minimum_capacity' => $stool->minimum_capacity,
            'join' => $stool->join,
            'deleted_at' => $stool->deleted_at,
        ];

        $mobileStool = \App\Models\Mobile\Stool::find($stool->id);
        if (!$mobileStool) {
            $mobileStool = \App\Models\Mobile\Stool::create($array);
        } else {
            $mobileStool->update($array);
        }

        // creamos el estatus para esta mesa
        \App\Models\Mobile\TableStatuses::create([
            'stool_id' => $mobileStool->id,
        ]);

        return $mobileStool;
    }

    /**
     * Delete a Stool from the mobile database.
     *
     * @param int $stoolId
     * @return void
     */
    public function deleteStool($stoolId): void
    {
        \App\Models\Mobile\Stool::where('id', $stoolId)->delete();
    }

    /**
     * Sync a LetterSection.
     *
     * @param LetterSection $letterSection
     * @param null $restaurant
     * @return \App\Models\Mobile\LetterSection
     */
    public function syncLetterSection(LetterSection $letterSection, MobileRestaurant $restaurant = null): \App\Models\Mobile\LetterSection
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $letterSection->load('items');

        $array = [
            'restaurant_id' => $restaurant->id,
            'id' => $letterSection->id,
            'branch_id' => $letterSection->branch_id,
            'name' => $letterSection->name,
            'description' => $letterSection->description,
            'status' => $letterSection->status,
            'order' => $letterSection->order ?? 0,
            'deleted_at' => $letterSection->deleted_at,
        ];

        $mobileLetterSection = \App\Models\Mobile\LetterSection::find($letterSection->id);
        if (!$mobileLetterSection) {
            $mobileLetterSection = \App\Models\Mobile\LetterSection::create($array);
        } else {
            $mobileLetterSection->update($array);
        }

        // Sync related LetterSectionItems
        $mainDbItemIds = $letterSection->items->pluck('id')->all();

        // Delete items from mobile DB that are no longer in the main DB for this section
        \App\Models\Mobile\LetterSectionItem::where(['letter_section_id' => $mobileLetterSection->id, 'restaurant_id' => $restaurant->id])
            ->whereNotIn('id', $mainDbItemIds)
            ->delete();

        // Create or Update items
        foreach ($letterSection->items as $letterSectionItem) {
            $this->syncLetterSectionItem($letterSectionItem, $restaurant);
        }

        return $mobileLetterSection;
    }

    /**
     * Delete a LetterSection from the mobile database.
     *
     * @param int $letterSectionId
     * @return void
     */
    public function deleteLetterSection($letterSectionId): void
    {
        // Delete related items first
        \App\Models\Mobile\LetterSectionItem::where('letter_section_id', $letterSectionId)->delete();

        // Delete the section itself
        \App\Models\Mobile\LetterSection::where('id', $letterSectionId)->delete();
    }

    /**
     * Sync a LetterSectionItem.
     *
     * @param LetterSectionItem $letterSectionItem
     * @return \App\Models\Mobile\LetterSectionItem
     */
    public function syncLetterSectionItem(LetterSectionItem $letterSectionItem, MobileRestaurant $restaurant = null): \App\Models\Mobile\LetterSectionItem
    {
        $letterSectionItem->load('section');
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $array = [
            'id' => $letterSectionItem->id, // ID from main DB
            'restaurant_id' => $restaurant->id,
            'branch_id' => $letterSectionItem->section->branch_id,
            'item_id' => $letterSectionItem->item_id,
            'letter_section_id' => $letterSectionItem->section->id,
        ];
        $mobileLetterSectionItem = \App\Models\Mobile\LetterSectionItem::find($letterSectionItem->id);
        if (!$mobileLetterSectionItem) {
            $mobileLetterSectionItem = \App\Models\Mobile\LetterSectionItem::create($array);
        } else {
            $mobileLetterSectionItem->update($array);
        }

        return $mobileLetterSectionItem;
    }

    public function deleteLetterSectionItem($letterSectionItemId): void
    {
        \App\Models\Mobile\LetterSectionItem::where('id', $letterSectionItemId)->delete();
    }

    /**
     * Sync a CompanyTypeRestaurant relationship.
     *
     * @param CompanyTypeRestaurant $companyTypeRestaurant
     * @param null $restaurant
     * @return TypeRestaurant
     */
    public function syncCompanyTypeRestaurant(CompanyTypeRestaurant $companyTypeRestaurant, MobileRestaurant $restaurant = null): TypeRestaurant
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $array = [
            'restaurant_id' => $restaurant->id,
            'type_restaurant_id' => $companyTypeRestaurant->type_restaurant_id,
            'id' => $companyTypeRestaurant->id,
        ];

        $mobileCompanyTypeRestaurant = TypeRestaurant::find($companyTypeRestaurant->id);
        if (!$mobileCompanyTypeRestaurant) {
            $mobileCompanyTypeRestaurant = TypeRestaurant::create($array);
        } else {
            $mobileCompanyTypeRestaurant->update($array);
        }

        return $mobileCompanyTypeRestaurant;
    }

    /**
     * Delete a CompanyTypeRestaurant relationship from the mobile database.
     *
     * @param int $typeRestaurantId
     * @return void
     */
    public function deleteCompanyTypeRestaurant($typeRestaurantId): void
    {
        TypeRestaurant::where('id', $typeRestaurantId)->delete();
    }

    /**
     * Sync an Offer.
     *
     * @param Offer $offer
     * @return \App\Models\Mobile\Offer
     */
    public function syncOffer(Offer $offer, MobileRestaurant $restaurant = null): \App\Models\Mobile\Offer
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $offer->load('items', 'menuFoods');

        $array = [
            'restaurant_id' => $restaurant->id,
            'id' => $offer->id,
            'branch_id' => $offer->branch_id,
            'offer' => $offer,
            'item_id' => $offer->item_id,
            'menu_id' => $offer->menu_food_id,
        ];
        $mobileOffer = \App\Models\Mobile\Offer::find($offer->id);
        if (!$mobileOffer) {
            $mobileOffer = \App\Models\Mobile\Offer::create($array);
        } else {
            $mobileOffer->update($array);
        }

        return $mobileOffer;
    }

    /**
     * Delete an Offer from the mobile database.
     *
     * @param int $offerId
     * @return void
     */
    public function deleteOffer($offerId): void
    {
        \App\Models\Mobile\Offer::where('id', $offerId)->delete();
    }

    /**
     * Sync a ProductBranch relationship.
     *
     * @param ProductBranch $productBranch
     * @param null $restaurant
     * @return \App\Models\Mobile\ProductBranch
     */
    public function syncProductBranch(ProductBranch $productBranch, MobileRestaurant $restaurant = null): \App\Models\Mobile\ProductBranch
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $array = [
            'id' => $productBranch->id,
            'restaurant_id' => $restaurant->id,
            'branch_id' => $productBranch->branch_id,
            'item_id' => $productBranch->item,
            'menu_id' => $productBranch->menu,
        ];
        $mobileProductBranch = \App\Models\Mobile\ProductBranch::find($productBranch->id);

        if (!$mobileProductBranch) {
            $mobileProductBranch = \App\Models\Mobile\ProductBranch::create($array);
        } else {
            $mobileProductBranch->update($array);
        }

        return $mobileProductBranch;
    }

    /**
     * Delete a ProductBranch relationship from the mobile database.
     *
     * @param ProductBranch $productBranch
     * @return void
     */
    public function deleteProductBranch(ProductBranch $productBranch): void
    {
        \App\Models\Mobile\ProductBranch::where('id', $productBranch->id)->delete();
    }

    /**
     * Sync a SiteAdmin configuration.
     *
     * @param SiteAdmin $siteAdmin
     * @param MobileRestaurant|null $restaurant
     * @return Config
     */
    public function syncSiteAdmin(SiteAdmin $siteAdmin, MobileRestaurant $restaurant = null): \App\Models\Mobile\Config
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $array = [
            'restaurant_id' => $restaurant->id,
            'branch_id' => $siteAdmin->branch_id,
            'id' => $siteAdmin->id,
            'config' => $siteAdmin->config,
        ];
        $mobileSiteAdmin = \App\Models\Mobile\Config::find($siteAdmin->id);
        if (!$mobileSiteAdmin) {
            $mobileSiteAdmin = \App\Models\Mobile\Config::create($array);
        } else {
            $mobileSiteAdmin->update($array);
        }

        return $mobileSiteAdmin;
    }

    /**
     * Delete a SiteAdmin configuration from the mobile database.
     *
     * @param int $id
     * @return void
     */
    public function deleteSiteAdmin($id): void
    {
        \App\Models\Mobile\Config::where('id', $id)->delete();
    }


    /**
     * Sync a LetterSection.
     *
     * @param MenuFoodStarterInclude $include
     * @return \App\Models\Mobile\MenuFoodStarterInclude
     */
    public function syncIncludeStarter(MenuFoodStarterInclude $include): \App\Models\Mobile\MenuFoodStarterInclude
    {
        $array = [
            'menu_id' => $include->menu_food_id,
            'id' => $include->id,
            "include" => $include->include ?? 0,
        ];
        $find = \App\Models\Mobile\MenuFoodStarterInclude::find($include->id);
        if (!$find) {
            $find = \App\Models\Mobile\MenuFoodStarterInclude::create($array);
        } else {
            $find->update($array);
        }

        return $find;
    }



    /**
     * Sync a LetterSection.
     *
     * @param MenuFoodDrinkInclude $include
     * @return \App\Models\Mobile\MenuFoodDrinkInclude
     */
    public function syncDrinkStarter(MenuFoodDrinkInclude $include): \App\Models\Mobile\MenuFoodDrinkInclude
    {
        $array = [
            'menu_id' => $include->menu_food_id,
            'id' => $include->id,
            "include" => $include->include ?? 0,
        ];
        $find = \App\Models\Mobile\MenuFoodDrinkInclude::find($include->id);
        if (!$find) {
            $find = \App\Models\Mobile\MenuFoodDrinkInclude::create($array);
        } else {
            $find->update($array);
        }

        return $find;
    }


    public function syncMethodPayment(MethodPayment $methodPayment, MobileRestaurant $restaurant = null)
    {
        if ($restaurant == null) {
            $restaurant = $this->getMobileRestaurant();
        }
        $array = [
            'id' => $methodPayment->id,
            'name' => $methodPayment->name,
            'status' => $methodPayment->status,
            'restaurant_id' => $restaurant->id,
        ];
        $mobile = \App\Models\Mobile\MethodPayment::find($methodPayment->id);
        if (!$mobile) {
            $mobile = \App\Models\Mobile\MethodPayment::create($array);
        } else {
            $mobile->update($array);
        }

        return $mobile;
    }

    /**
     * Delete a MethodPayment configuration from the mobile database.
     *
     * @param int $id
     * @return void
     */
    public function deleteMethodPayment($id): void
    {
        \App\Models\Mobile\MethodPayment::where('id', $id)->delete();
    }
}
