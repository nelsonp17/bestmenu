<?php

namespace App\Console\Commands;

use App\Http\Controllers\SyncController;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CompanyTypeRestaurant;
use App\Models\CoreCompany;
use App\Models\DiningTable;
use App\Models\Item;
use App\Models\LetterSection;
use App\Models\MenuFood;
use App\Models\MenuFoodSalad;
use App\Models\Mobile\MenuFoodDessert;
use App\Models\Mobile\MenuFoodDrink;
use App\Models\Mobile\MenuFoodMain;
use App\Models\Mobile\MenuFoodStarter;
use App\Models\Mobile\Restaurant;
use App\Models\Offer;
use App\Models\ProductBranch;
use App\Models\SiteAdmin;
use App\Models\Tenant;
use App\Models\Zone;
use App\Models\ZoneStool;
use Illuminate\Console\Command;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedById;

class SyncDatabases extends Command
{
    /**
     * The name and signature of the console command.
     * php artisan app:sync-databases
     * php artisan app:sync-databases --tenant=1
     *
     *
     * @var string
     */
    protected $signature = 'app:sync-databases {--tenant}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincronización de bases de datos entre tenant y mobile';

    /**
     * Execute the console command.
     * @throws TenantCouldNotBeIdentifiedById
     */
    public function handle()
    {
        $tenantID = $this->option('tenant');
        if ($tenantID) {
            $tenant = Tenant::find($tenantID);
            if (!$tenant) {
                $this->error('Tenant not found');
                return Command::FAILURE;
            }
            $this->sync2($tenant);

        }else{
            $tenants = Tenant::all();

            foreach ($tenants as $tenant) {
                $this->info("Sincronizando tenant: {$tenant->id}");
                $this->sync2($tenant);
            }
        }

        $this->info('All tenants synchronized successfully!');
    }


    public function sync2(Tenant $tenant)
    {
        $controller = new SyncController();
        tenancy()->initialize($tenant);
        $controller->syncAllForTenant($tenant);
        tenancy()->end();
    }

    /**
     * @throws TenantCouldNotBeIdentifiedById
     */
    public function sync(Tenant $tenant)
    {
        tenancy()->initialize($tenant);
        $company = $tenant->tenancyCompany->company;
        $subscription = $company->subscriptions->first();

        $is_active = $subscription->is_active;
        $restaurant = Restaurant::updateOrCreate(
            [
                'tenant_id' => $tenant->id,
                'restaurant_id' => $company->id,
                'name' => $company->name,
            ],
            [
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
            ]
        );

        $menus = MenuFood::with('mains', 'salads', 'starters', 'drinks', 'desserts', 'tax', 'offer')->get();
        foreach ($menus as $menu) {
            $relations = ['desserts', 'drinks', 'salads', 'mains', 'starters'];
            $relationsWithItemsCount = collect($relations)
                ->filter(fn($relation) => $menu->{$relation}->isNotEmpty())
                ->count();

            $is_full = $relationsWithItemsCount >= 2;

            $mobileMenu = \App\Models\Mobile\Menu::updateOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'menu_id' => $menu->id,
                ],
                [
                    'tax_id' => $menu->tax_id,
                    'name' => $menu->name,
                    'slug' => $menu->slug,
                    'caution' => $menu->caution,
                    'description' => $menu->description,
                    'price' => $menu->price,
                    'status' => $menu->status,
                    'order' => $menu->order,
                    'food_prep' => $menu->food_prep,
                    'prepared_by' => $menu->prepared_by,
                    'is_main_image' => $menu->is_main_image,
                    'is_featured' => $menu->is_featured,
                    'deleted_at' => $menu->deleted_at,
                    'is_full' => $is_full,
                    'image' => $menu->thumb,
                ]
            );

            // Sync menu items
            $this->syncMenuItems(MenuFoodDessert::class, $menu->desserts, $restaurant->id, $mobileMenu->id);
            $this->syncMenuItems(MenuFoodDrink::class, $menu->drinks, $restaurant->id, $mobileMenu->id);
            $this->syncMenuItems(MenuFoodMain::class, $menu->mains, $restaurant->id, $mobileMenu->id);
            $this->syncMenuItems(MenuFoodStarter::class, $menu->starters, $restaurant->id, $mobileMenu->id);
            $this->syncMenuItems(\App\Models\Mobile\MenuFoodSalad::class, $menu->salads, $restaurant->id, $mobileMenu->id);

            // Sincroniza la configuración de inclusión de entrantes, obteniendo el dato del menú original.
            \App\Models\Mobile\MenuFoodStarterInclude::updateOrCreate([
               'menu_id' => $mobileMenu->id,
            ], ["include" => $menu->includeStarter?->include ?? 0]);

            // Sincroniza la configuración de inclusión de bebidas, obteniendo el dato del menú original.
            \App\Models\Mobile\MenuFoodDrinkInclude::updateOrCreate([
               'menu_id' => $mobileMenu->id,
            ], ["include" => $menu->includeDrink?->include ?? 0]);
        }

        $items = Item::with('variations.itemAttribute', 'extras', 'addons', 'tax', 'offer')->get();
        foreach ($items as $item) {
            \App\Models\Mobile\Item::updateOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'item_id' => $item->id,
                ],
                [
                    'tax_id' => $item->tax_id,
                    'name' => $item->name,
                    'slug' => $item->slug,
                    'caution' => $item->caution,
                    'description' => $item->description,
                    'price' => $item->price,
                    'status' => $item->status,
                    'order' => $item->order,
                    'is_featured' => $item->is_featured,
                    'food_prep' => $item->food_prep,
                    'prepared_by' => $item->prepared_by,
                    'is_main_image' => $item->is_main_image,
                    'deleted_at' => $item->deleted_at,
                    'tax' => $item->tax,
                    'item' => $item,
                    'offer' => $item->offer,
                    'addons' => $item->addons,
                    'extras' => $item->extras,
                    'variations' => $item->variations,
                    'image' => $item->thumb,
                ]
            );
        }

        $branches = Branch::all();
        foreach ($branches as $branch) {
            $array = $branch->toArray();
            $array['restaurant_id'] = $restaurant->id;
            $array['branch_id'] = $branch->id;
            $array['id'] = null;

            $mobileBranch = \App\Models\Mobile\Branch::updateOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'branch_id' => $branch->id,
                ],
                $array,
            );

            $zones = Zone::where('branch_id', $branch->id)->with('diningTables')->get();
            foreach ($zones as $zone) {
                \App\Models\Mobile\Zone::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'branch_id' => $mobileBranch->id,
                        'zone_id' => $zone->id,
                    ],
                    [
                        'name' => $zone->name,
                        'description' => $zone->description,
                        'status' => $zone->status,
                    ]
                );
                $diningTables = $zone->diningTables ?? [];
                foreach ($diningTables as $diningTable) {
                    \App\Models\Mobile\DiningTable::updateOrCreate(
                        [
                            'branch_id' => $mobileBranch->id,
                            'restaurant_id' => $restaurant->id,
                            'dining_table_id' => $diningTable->id,
                        ],
                        [
                            'zone_id' => $diningTable->zone_id,
                            'table_number' => $diningTable->table_number,
                            'status' => $diningTable->status,
                            'description' => $diningTable->description,
                            'maximum_capacity' => $diningTable->maximum_capacity,
                            'minimum_capacity' => $diningTable->minimum_capacity,
                            'join' => $diningTable->join,
                        ]
                    );
                }
            }

            $zonesStools = ZoneStool::where('branch_id', $branch->id)->with('stool')->get();
            foreach ($zonesStools as $zonesStool) {
                \App\Models\Mobile\ZoneStool::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'branch_id' => $mobileBranch->id,
                        'zone_stool_id' => $zonesStool->id,
                        'name' => $zonesStool->name,
                        'description' => $zonesStool->description,
                        'status' => $zonesStool->status,
                    ],
                    [
                        'deleted_at' => $zonesStool->deleted_at,
                    ]
                );
                $stools = $zonesStool->stool;
                foreach ($stools as $stool) {
                    \App\Models\Mobile\Stool::updateOrCreate(
                        [
                            'branch_id' => $mobileBranch->id,
                            'restaurant_id' => $restaurant->id,
                            'dining_table_id' => $stool->id,
                        ],
                        [
                            'zone_stool_id' => $stool->zone_stool_id,
                            'table_number' => $stool->table_number,
                            'status' => $stool->status,
                            'description' => $stool->description,
                            'maximum_capacity' => $stool->maximum_capacity,
                            'minimum_capacity' => $stool->minimum_capacity,
                            'join' => $stool->join,
                            'deleted_at' => $stool->deleted_at,
                        ]
                    );
                }
            }


            $letterSections = LetterSection::where('branch_id', $branch->id)->with('items')->get();
            foreach ($letterSections as $letterSection) {
                $mobileLetterSection = \App\Models\Mobile\LetterSection::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'letter_section_id' => $letterSection->id,
                    ],
                    [
                        'branch_id' => $mobileBranch->id,
                        'name' => $letterSection->name,
                        'description' => $letterSection->description,
                        'status' => $letterSection->status,
                        'order' => $letterSection->order,
                        'deleted_at' => $letterSection->deleted_at,
                    ]
                );
            }

            foreach ($letterSections as $letterSection) {
                // Sync LetterSectionItems for the current section
                foreach ($letterSection->items as $letterSectionItem) {
                    $mobileItem = \App\Models\Mobile\Item::where('item_id', $letterSectionItem->item_id)
                        ->where('restaurant_id', $restaurant->id)
                        ->first();

                    if ($mobileItem) {
                        \App\Models\Mobile\LetterSectionItem::updateOrCreate(
                            [
                                'restaurant_id' => $restaurant->id,
                                'letter_section_id' => $letterSectionItem->id, // ID from main DB
                            ],
                            [
                                'branch_id' => $mobileBranch->id,
                                'item_id' => $mobileItem->id,
                            ]
                        );
                    }
                }
            }


            $offers = Offer::where('branch_id', $branch->id)->with('items', 'menuFoods')->get();
            foreach ($offers as $offer) {
                \App\Models\Mobile\Offer::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'offer_id' => $offer->id,
                        'branch_id' => $offer->branch_id,
                        'branch_parent_id' => $mobileBranch->id,
                    ],
                    [
                        'offer' => $offer,
                        'item_id' => $offer->item_id,
                        'menu_id' => $offer->menu_food_id,
                    ]
                );
            }

            $productBranches = ProductBranch::where('branch_id', $branch->id)->get();
            foreach ($productBranches as $productBranch) {
                \App\Models\Mobile\ProductBranch::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'branch_id' => $mobileBranch->id,
                        'item_id' => $productBranch->item,
                        'menu_id' => $productBranch->menu
                    ],
                    [
                    ]
                );
            }

            $sitesAdmin = SiteAdmin::where('branch_id', $branch->id)->get();
            foreach ($sitesAdmin as $siteAdmin) {
                \App\Models\Mobile\Config::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'branch_id' => $mobileBranch->id,
                    ],
                    [
                        'config' => $siteAdmin->config,
                    ]
                );
            }
        }

        $companyTypeRestaurants = CompanyTypeRestaurant::all();
        foreach ($companyTypeRestaurants as $companyTypeRestaurant) {
            \App\Models\Mobile\TypeRestaurant::updateOrCreate(
                [
                    'restaurant_id' => $restaurant->id,
                    'type_restaurant_id' => $companyTypeRestaurant->type_restaurant_id,
                ]
            );
        }

        tenancy()->end();
    }

    /**
     * Helper function to sync related menu items (desserts, drinks, etc.).
     *
     * @param string $modelClass The mobile model class to use.
     * @param \Illuminate\Database\Eloquent\Collection $items The collection of items from the tenant DB.
     * @param int $restaurantId The ID of the mobile restaurant.
     * @param int $mobileMenuId The ID of the mobile menu.
     */
    private function syncMenuItems(string $modelClass, $items, int $restaurantId, int $mobileMenuId): void
    {
        foreach ($items as $item) {
            // Atributos para buscar o crear/actualizar
            $attributes = [
                'restaurant_id' => $restaurantId,
                'menu_id' => $mobileMenuId,
                'menu_food_id' => $item->menu_food_id, // FK al menú del tenant
                'name' => $item->name,
                'price' => $item->price,
                'status' => $item->status,
                'food_prep' => $item->food_prep,
                'prepared_by' => $item->prepared_by,
                'deleted_at' => $item->deleted_at,
            ];

            // Usamos el ID del item del tenant para asegurar un registro único en la BD móvil
            $modelClass::updateOrCreate(['id' => $item->id], $attributes);
        }
    }
}
