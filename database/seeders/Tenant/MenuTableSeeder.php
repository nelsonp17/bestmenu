<?php

namespace Database\Seeders\Tenant;

use App\Libraries\AppLibrary;
use App\Models\Menu;
use Illuminate\Database\Seeder;


class MenuTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Menu::truncate();

        $menus = [
            [
                'name'       => 'Dashboard',
                'language'   => 'home',
                'url'        => 'dashboard',
                'icon'       => 'lab lab-dashboard',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name'       => 'Stock',
                'language'   => 'stock',
                'url'        => '#',
                'icon'       => 'lab ',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
                    [
                        'name'       => 'Menu Foods',
                        'language'   => 'menu_foods',
                        'url'        => 'menu-foods',
                        'icon'       => 'lab lab-reserve-line',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()

                    ],
                    [
                        'name'       => 'Items',
                        'language'   => 'items',
                        'url'        => 'items',
                        'icon'       => 'lab lab-items',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()

                    ],
                    [
                        'name'       => 'Dining Tables',
                        'language'   => 'dining_tables',
                        'url'        => 'dining-tables',
                        'icon'       => 'lab lab-dining-table',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'name'       => 'Stools',
                        'language'   => 'stools',
                        'url'        => 'stools',
                        'icon'       => 'lab lab-dining-table',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                ],
            ],
            [
                'name'       => 'Pos & Orders',
                'language'   => 'pos_and_orders',
                'url'        => '#',
                'icon'       => 'lab lab-pos',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
//                    [
//                        'name'       => 'POS',
//                        'url'        => 'pos',
//                        'language'   => 'pos',
//                        'icon'       => 'lab lab-pos',
//                        'priority'   => 100,
//                        'status'     => 1,
//                        'created_at' => now(),
//                        'updated_at' => now()
//
//                    ],
                    /*  [
                        'name'       => 'POS Orders',
                        'language'   => 'pos_orders',
                        'url'        => 'pos-orders',
                        'icon'       => 'lab lab-pos-orders',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],*/
                    [
                        'name'       => 'Table Orders',
                        'language'   => 'table_orders',
                        'url'        => 'table-orders',
                        'icon'       => 'lab lab-reserve-line',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()

                    ],
//                    [
//                        'name'       => 'Kitchen',
//                        'language'   => 'kitchen',
//                        'url'        => 'kitchen',
//                        'icon'       => 'lab lab-reserve-line',
//                        'priority'   => 100,
//                        'status'     => 1,
//                        'created_at' => now(),
//                        'updated_at' => now()
//
//                    ],
//                    [
//                        'name'       => 'Food Orders',
//                        'language'   => 'food_orders',
//                        'url'        => 'food-orders',
//                        'icon'       => 'lab lab-reserve-line',
//                        'priority'   => 100,
//                        'status'     => 1,
//                        'created_at' => now(),
//                        'updated_at' => now()
//
//                    ]
                ],
            ],
            [
                'name'       => 'Reserves',
                'language'   => 'reserves',
                'url'        => '#',
                'icon'       => 'lab ',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
                    [
                        'name'       => 'Reserves',
                        'language'   => 'reserves',
                        'url'        => 'reserve',
                        'icon'       => 'lab lab-dining-table',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                ],
            ],
            [
                'name'       => 'Promo',
                'language'   => 'promo',
                'url'        => '#',
                'icon'       => 'lab ',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
                    [
                        'name'       => 'Offers',
                        'language'   => 'offers',
                        'url'        => 'offers',
                        'icon'       => 'lab lab-offers',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()

                    ]
                ]
            ],
            [
                'name'       => 'Users',
                'language'   => 'users',
                'url'        => '#',
                'icon'       => 'lab ',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
                    [
                        'name'       => 'CustomersType',
                        'language'   => 'customers',
                        'url'        => 'customers',
                        'icon'       => 'lab lab-customers',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'name'       => 'Employees',
                        'language'   => 'employees',
                        'url'        => 'users', // mantener URL original, re-dirección en rutas
                        'icon'       => 'lab lab-employee',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                ]
            ],
            // [
            //     'name'       => 'Transactions',
            //     'language'   => 'transactions',
            //     'url'        => '#',
            //     'icon'       => 'lab ',
            //     'priority'   => 100,
            //     'status'     => 1,
            //     'created_at' => now(),
            //     'updated_at' => now(),
            //     'children'   => [
            //         [
            //             'name'       => 'Pasarelas Pago',
            //             'language'   => 'payment_gateways',
            //             'url'        => 'transactions',
            //             'icon'       => 'lab lab-transactions',
            //             'priority'   => 100,
            //             'status'     => 1,
            //             'created_at' => now(),
            //             'updated_at' => now()

            //         ],
            //     ]
            // ],
            [
                'name'       => 'Reports',
                'language'   => 'reports',
                'url'        => '#',
                'icon'       => 'lab ',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
                    [
                        'name'       => 'Sales Report',
                        'language'   => 'sales_report',
                        'url'        => 'sales-report',
                        'icon'       => 'lab lab-sales-report',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()

                    ],
                    [
                        'name'       => 'Articles Report',
                        'language'   => 'articles_report',
                        'url'        => 'articles-report',
                        'icon'       => 'lab lab-items-report',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    // [
                    //     'name'       => 'Credit Balance Report',
                    //     'language'   => 'credit_balance_report',
                    //     'url'        => 'credit-balance-report',
                    //     'icon'       => 'lab lab-credit-balance-report',
                    //     'priority'   => 100,
                    //     'status'     => 1,
                    //     'created_at' => now(),
                    //     'updated_at' => now()
                    // ]

                ]
            ],
            [
                'name'       => 'Setup',
                'language'   => 'setup',
                'url'        => '#',
                'icon'       => 'lab ',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
                    [
                        'name'       => 'Administrations',
                        'language'   => 'administrations',
                        'url'        => 'administrations',
                        'icon'       => 'lab lab-settings',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                ]
            ],

            [
                'name'       => 'ClientSubscription',
                'language'   => 'subscription',
                'url'        => '#',
                'icon'       => 'lab ',
                'priority'   => 100,
                'status'     => 1,
                'created_at' => now(),
                'updated_at' => now(),
                'children'   => [
                    [
                        'name'       => 'contracted plan',
                        'language'   => 'contracted_plan',
                        'url'        => 'contracted-plan',
                        'icon'       => 'lab lab-sales-report',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'name'       => 'payment method',
                        'language'   => 'payment_method',
                        'url'        => 'payment-method',
                        'icon'       => 'lab lab-transactions',
                        'priority'   => 100,
                        'status'     => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                ]
            ],

        ];

        Menu::insert(AppLibrary::associativeToNumericArrayBuilder($menus));
    }
}
