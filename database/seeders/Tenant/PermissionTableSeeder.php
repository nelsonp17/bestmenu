<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            [
                'title'      => 'Dashboard',
                'name'       => 'dashboard',
                'guard_name' => 'sanctum',
                'url'        => 'dashboard',
            ],
            [
                'title'      => 'Items',
                'name'       => 'items',
                'guard_name' => 'sanctum',
                'url'        => 'items',
                'children'   => [
                    ['title' => 'Items Create', 'name' => 'items_create', 'guard_name' => 'sanctum', 'url' => 'items/create'],
                    ['title' => 'Items Edit', 'name' => 'items_edit', 'guard_name' => 'sanctum', 'url' => 'items/edit'],
                    ['title' => 'Items Delete', 'name' => 'items_delete', 'guard_name' => 'sanctum', 'url' => 'items/delete'],
                    ['title' => 'Items Show', 'name' => 'items_show', 'guard_name' => 'sanctum', 'url' => 'items/show'],
                ]
            ],
            [
                'title'      => 'Menu Foods',
                'name'       => 'menu-foods',
                'guard_name' => 'sanctum',
                'url'        => 'menu-foods',
                'children'   => [
                    ['title' => 'Menu foods Create', 'name' => 'menu-foods_create', 'guard_name' => 'sanctum', 'url' => 'menu-foods/create'],
                    ['title' => 'Menu Foods Edit', 'name' => 'menu-foods_edit', 'guard_name' => 'sanctum', 'url' => 'menu-foods/edit'],
                    ['title' => 'Menu Foods Delete', 'name' => 'menu-foods_delete', 'guard_name' => 'sanctum', 'url' => 'menu-foods/delete'],
                    ['title' => 'Menu Foods Show', 'name' => 'menu-foods_show', 'guard_name' => 'sanctum', 'url' => 'menu-foods/show'],
                ]
            ],
            [
                'title'      => 'Dining Tables',
                'name'       => 'dining-tables',
                'guard_name' => 'sanctum',
                'url'        => 'dining-tables',
                'children'   => [
                    ['title' => 'Dining Tables Create', 'name' => 'dining_tables_create', 'guard_name' => 'sanctum', 'url' => 'dining-table/create'],
                    ['title' => 'Dining Tables Edit', 'name' => 'dining_tables_edit', 'guard_name' => 'sanctum', 'url' => 'dining-table/edit'],
                    ['title' => 'Dining Tables Delete', 'name' => 'dining_tables_delete', 'guard_name' => 'sanctum', 'url' => 'dining-tables/delete'],
                    ['title' => 'Dining Tables Show', 'name' => 'dining_tables_show', 'guard_name' => 'sanctum', 'url' => 'dining-tables/show'],
                ]
            ],
//            [
//                'title'      => 'POS',
//                'name'       => 'pos',
//                'guard_name' => 'sanctum',
//                'url'        => 'pos',
//            ],
//            [
//                'title'      => 'POS Orders',
//                'name'       => 'pos-orders',
//                'guard_name' => 'sanctum',
//                'url'        => 'pos-orders',
//            ],
//            [
//                'title'      => 'Table Orders',
//                'name'       => 'table-orders',
//                'guard_name' => 'sanctum',
//                'url'        => 'table-orders',
//            ],
            [
                'title'      => 'Offers',
                'name'       => 'offers',
                'guard_name' => 'sanctum',
                'url'        => 'offers',
                'children'   => [
                    ['title' => 'Offers Create', 'name' => 'offers_create', 'guard_name' => 'sanctum', 'url' => 'offers/create'],
                    ['title' => 'Offers Edit', 'name' => 'offers_edit', 'guard_name' => 'sanctum', 'url' => 'offers/edit'],
                    ['title' => 'Offers Delete', 'name' => 'offers_delete', 'guard_name' => 'sanctum', 'url' => 'offers/delete'],
                    ['title' => 'Offers Show', 'name' => 'offers_show', 'guard_name' => 'sanctum', 'url' => 'offers/show'],
                ]
            ],
            [
                'title'      => 'Administrators',
                'name'       => 'administrators',
                'guard_name' => 'sanctum',
                'url'        => 'administrators',
                'children'   => [
                    ['title' => 'Administrators Create', 'name' => 'administrators_create', 'guard_name' => 'sanctum', 'url' => 'administrators/create'],
                    ['title' => 'Administrators Edit', 'name' => 'administrators_edit', 'guard_name' => 'sanctum', 'url' => 'administrators/edit'],
                    ['title' => 'Administrators Delete', 'name' => 'administrators_delete', 'guard_name' => 'sanctum', 'url' => 'administrators/delete'],
                    ['title' => 'Administrators Show', 'name' => 'administrators_show', 'guard_name' => 'sanctum', 'url' => 'administrators/show'],
                ]
            ],
//            [
//                'title'      => 'Delivery Boys',
//                'name'       => 'delivery-boys',
//                'guard_name' => 'sanctum',
//                'url'        => 'delivery-boys',
//                'children'   => [
//                    ['title' => 'Delivery Boys Create', 'name' => 'delivery-boys_create', 'guard_name' => 'sanctum', 'url' => 'delivery-boys/create'],
//                    ['title' => 'Delivery Boys Edit', 'name' => 'delivery-boys_edit', 'guard_name' => 'sanctum', 'url' => 'delivery-boys/edit'],
//                    ['title' => 'Delivery Boys Delete', 'name' => 'delivery-boys_delete', 'guard_name' => 'sanctum', 'url' => 'delivery-boys/delete'],
//                    ['title' => 'Delivery Boys Show', 'name' => 'delivery-boys_show', 'guard_name' => 'sanctum', 'url' => 'delivery-boys/show'],
//                ]
//            ],
//            [
//                'title'      => 'Diners',
//                'name'       => 'diners',
//                'guard_name' => 'sanctum',
//                'url'        => 'diner',
//                'children'   => [
//                    ['title' => 'Diner Create', 'name' => 'diner_create', 'guard_name' => 'sanctum', 'url' => 'diner/create'],
//                    ['title' => 'Diner Edit', 'name' => 'diner_edit', 'guard_name' => 'sanctum', 'url' => 'diner/edit'],
//                    ['title' => 'Diner Delete', 'name' => 'diner_delete', 'guard_name' => 'sanctum', 'url' => 'diner/delete'],
//                    ['title' => 'Diner Show', 'name' => 'diner_show', 'guard_name' => 'sanctum', 'url' => 'diner/show'],
//                ]
//            ],
            [
                'title'      => 'CustomersType',
                'name'       => 'customers',
                'guard_name' => 'sanctum',
                'url'        => 'customers',
                'children'   => [
                    ['title' => 'CustomersType Create', 'name' => 'customers_create', 'guard_name' => 'sanctum', 'url' => 'customers/create'],
                    ['title' => 'CustomersType Edit', 'name' => 'customers_edit', 'guard_name' => 'sanctum', 'url' => 'customers/edit'],
                    ['title' => 'CustomersType Delete', 'name' => 'customers_delete', 'guard_name' => 'sanctum', 'url' => 'customers/delete'],
                    ['title' => 'CustomersType Show', 'name' => 'customers_show', 'guard_name' => 'sanctum', 'url' => 'customers/show'],
                ]
            ],
            [
                'title'      => 'Employees',
                'name'       => 'employees',
                'guard_name' => 'sanctum',
                'url'        => 'employees',
                'children'   => [
                    ['title' => 'Employees Create', 'name' => 'employees_create', 'guard_name' => 'sanctum', 'url' => 'employees/create'],
                    ['title' => 'Employees Edit', 'name' => 'employees_edit', 'guard_name' => 'sanctum', 'url' => 'employees/edit'],
                    ['title' => 'Employees Delete', 'name' => 'employees_delete', 'guard_name' => 'sanctum', 'url' => 'employees/delete'],
                    ['title' => 'Employees Show', 'name' => 'employees_show', 'guard_name' => 'sanctum', 'url' => 'employees/show'],
                ]
            ],
            // [
            //     'title'      => 'Transactions',
            //     'name'       => 'transactions',
            //     'guard_name' => 'sanctum',
            //     'url'        => 'transactions',
            // ],
            [
                'title'      => 'Sales Report',
                'name'       => 'sales-report',
                'guard_name' => 'sanctum',
                'url'        => 'sales-report',
            ],
            [
                'title'      => 'Items Report',
                'name'       => 'items-report-letter',
                'guard_name' => 'sanctum',
                'url'        => 'items-report-letter',
            ],
            [
                'title'      => 'Menu Foods Report',
                'name'       => 'items-report-menu',
                'guard_name' => 'sanctum',
                'url'        => 'items-report-menu',
            ],
            // [
            //     'title'      => 'Credit Balance Report',
            //     'name'       => 'credit-balance-report',
            //     'guard_name' => 'sanctum',
            //     'url'        => 'credit-balance-report',
            // ],
            [
                'title'      => 'Contracted Plan',
                'name'       => 'contracted-plan',
                'guard_name' => 'sanctum',
                'url'        => 'contracted-plan',
            ],
            [
                'title'      => 'Payment Method',
                'name'       => 'payment-method',
                'guard_name' => 'sanctum',
                'url'        => 'payment-method',
            ],
            [
                'title'      => 'Notifications',
                'name'       => 'notifications',
                'guard_name' => 'sanctum',
                'url'        => 'notifications',
            ],
//            [
//                'title'      => 'Settings',
//                'name'       => 'settings',
//                'guard_name' => 'sanctum',
//                'url'        => 'settings',
//            ],
            [
                'title'      => 'administrations',
                'name'       => 'administrations',
                'guard_name' => 'sanctum',
                'url'        => 'administrations',
            ],
            [
                'title'      => 'Reserve',
                'name'       => 'reserve',
                'guard_name' => 'sanctum',
                'url'        => 'reserve',
                'children'   => [
                    ['title' => 'Reserve Create', 'name' => 'reserve__create', 'guard_name' => 'sanctum', 'url' => 'reserve/create'],
                    ['title' => 'Reserve Edit', 'name' => 'reserve_edit', 'guard_name' => 'sanctum', 'url' => 'reserve/edit'],
                    ['title' => 'Reserve Delete', 'name' => 'reserve_delete', 'guard_name' => 'sanctum', 'url' => 'reserve/delete'],
                    ['title' => 'Reserve Show', 'name' => 'reserve_show', 'guard_name' => 'sanctum', 'url' => 'reserve/show'],
                ]
            ],
            [
                'title'      => 'Stools',
                'name'       => 'stools',
                'guard_name' => 'sanctum',
                'url'        => 'stools',
                'children'   => [
                    ['title' => 'Stools Create', 'name' => 'stools_create', 'guard_name' => 'sanctum', 'url' => 'stools/create'],
                    ['title' => 'Stools Edit', 'name' => 'stools_edit', 'guard_name' => 'sanctum', 'url' => 'stools/edit'],
                    ['title' => 'Stools Delete', 'name' => 'stools_delete', 'guard_name' => 'sanctum', 'url' => 'stools/delete'],
                    ['title' => 'Stools Show', 'name' => 'stools_show', 'guard_name' => 'sanctum', 'url' => 'stools/show'],
                ]
            ],
        ];

        $this->createPermissions($permissions);
    }

    private function createPermissions(array $permissions, int $parentId = 0)
    {
        foreach ($permissions as $permissionData) {
            $children = $permissionData['children'] ?? null;
            unset($permissionData['children']);

            $permissionData['parent'] = $parentId;

            $permission = Permission::updateOrCreate(
                ['name' => $permissionData['name'], 'guard_name' => $permissionData['guard_name']],
                $permissionData
            );

            if ($children) {
                $this->createPermissions($children, $permission->id);
            }
        }
    }
}
