<?php

namespace Database\Seeders\Central;

use App\Models\Service;
use Illuminate\Database\Seeder;
// Quita PaymentMethod si no se usa directamente aquí, Service::updateOrCreate es suficiente.
// use App\Models\PaymentMethod; // Comentado ya que no se usa directamente

class ServicesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define los datos de los servicios que deben existir
        $services = [
            // Gestión de restaurantes
            [
                'name' => "Gestión de restaurantes",
                'description' => "Gestión de restaurantes con todas las funciones hasta 5 usuarios por sucursal. Para más usuario es necesario contratar un paquete de usuario aplicable a todas las sucursales.",
                'term' => "<p>Acepta los términos y condiciones</p>",
                'plan' => [
                    'offers' => [
                        [
                            'from' => '1/12',
                            'until' => '31/12',
                            'discount' => '4%',
                            'description' => 'Descuento por festividades de diciembre',
                        ],
                        [
                            'from' => '1/01',
                            'until' => '7/01',
                            'discount' => '3%',
                            'description' => 'Descuento de inicio del año',
                        ],
                        [
                            'from' => '20/10',
                            'until' => '31/10',
                            'discount' => '2%',
                            'description' => 'Descuento de Halloween',
                        ],
                        [
                            'from' => '24/11',
                            'until' => '26/11',
                            'discount' => '8%',
                            'description' => 'Oferta de Black Friday',
                        ],
                    ],
                    'apply_offers' => true,
                    'apply_discount_per_year' => true,
                    'plans' => [
                        [
                            'id' => 1,
                            'name' => 'Básico',
                            'price' => 36.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Registrar hasta 2 usuarios',
                                'Realizar hasta 500 pedidos por mes',
                            ],
                            'functions' => [
                                'user_max' => 2,
                                'orders_per_month' => 500,
                                'multi_branch' => false,
                                'reserves_google' => false,
                                'user_extra' => [
                                    'price' => 0,
                                    'enabled' => false,
                                ],
                            ],
                            'discount_per_year' => 3,
                        ],
                        [
                            'id' => 2,
                            'name' => 'Popular',
                            'price' => 49.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Registrar hasta 5 usuarios',
                                'Realizar hasta 2000 pedidos por mes',
                            ],
                            'functions' => [
                                'user_max' => 5,
                                'orders_per_month' => 2000,
                                'multi_branch' => false,
                                'reserves_google' => false,
                                'user_extra' => [
                                    'price' => 0,
                                    'enabled' => false,
                                ],
                            ],
                            'discount_per_year' => 3,
                        ],
                        [
                            'id' => 3,
                            'name' => 'Plus',
                            'price' => 79.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Registrar hasta 20 usuarios',
                                'Realizar hasta 10.000 pedidos por mes',
                                'Dar de alta más sucursales',
                                'Hacer reservas con google',
                            ],
                            'functions' => [
                                'user_max' => 20,
                                'orders_per_month' => 10000,
                                'multi_branch' => true,
                                'reserves_google' => true,
                                'user_extra' => [
                                    'price' => 0,
                                    'enabled' => false,
                                ],
                            ],
                            'discount_per_year' => 3.5,
                        ],
                        [
                            'id' => 4,
                            'name' => 'Premium',
                            'price' => 199.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Registrar hasta 50 usuarios',
                                'Realizar pedidos ilimitados',
                                'Dar de alta más sucursales',
                                'Hacer reservas con google',
                            ],
                            'functions' => [
                                'user_max' => 50,
                                'orders_per_month' => -1,
                                'multi_branch' => true,
                                'reserves_google' => true,
                                'user_extra' => [
                                    'price' => 2,
                                    'enabled' => true,
                                ],
                            ],
                            'discount_per_year' => 5,
                        ],
                    ],
                ],
                'billing_cycle' => ["1 month", "1 year"],
                'trial_period' => true,
                'trial_duration' => 30,
                'is_test_instance' => true,
                'data' => [
                    "documentation" => null,
                ]
            ],

            // Paquete de usuarios extras
            [
                'name' => "Paquete de usuarios extras",
                "description" => "Paquete de usuarios extras",
                'term' => "<p>Acepta los términos y condiciones</p>",
                'plan' => [
                    'offers' => [],
                    'apply_offers' => false,
                    'apply_discount_per_year' => true,
                    'plans' => [
                        [
                            'name' => 'Básico',
                            'price' => 9.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Capacidad de usuarios aumentada en 1 a todas las sucursales. Podrá tener máximo 6 usuarios por sucursal',
                            ],
                            'functions' => [
                                'add_max_users' => 1,
                            ],
                            'discount_per_year' => 5,
                        ],
                        [
                            'name' => 'Pro',
                            'price' => 12.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Capacidad de usuarios aumentada en 3 a todas las sucursales. Podrá tener máximo 9 usuarios por sucursal',
                            ],
                            'functions' => [
                                'add_max_users' => 3,
                            ],
                            'discount_per_year' => 5,
                        ],
                        [
                            'name' => 'Ultra',
                            'price' => 20.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Capacidad de usuarios aumentada en 20 a todas las sucursales. Podrá tener máximo 20 usuarios por sucursal',
                            ],
                            'functions' => [
                                'add_max_users' => 20,
                            ],
                        ],
                        [
                            'name' => 'Max',
                            'price' => 50.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Capacidad de usuarios aumentada en 200 a todas las sucursales. Podrá tener máximo 200 usuarios por sucursal',
                            ],
                            'functions' => [
                                'add_max_users' => 200,
                            ],
                            'discount_per_year' => 5,
                        ],
                    ],
                ],
                'billing_cycle' => ["1 month", "3 months", "6 months", "1 year"],
                'trial_period' => false,
                'trial_duration' => 0,
                'is_test_instance' => false,
                'data' => [
                    "documentation" => null,
                ]
            ],

            // Respaldo/Restauración de datos
            [
                'name' => "Respaldo/Restauración de datos",
                "description" => "Respaldo/Restauración de datos",
                'term' => "<p>Acepta los términos y condiciones</p>",
                'plan' => [
                    'offers' => [],
                    'apply_offers' => false,
                    'apply_discount_per_year' => true,
                    'plans' => [
                        [
                            'name' => 'Básico',
                            'price' => 20.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Respaldar la base de datos de tu servicio de gestión de restaurantes. Permite 10 respaldos y Restauraciónes ilimitadas',
                            ],
                            'functions' => [
                                'backup_limit' => 10,
                                'restore' => -1,
                            ],
                            'discount_per_year' => 5,
                        ],
                        [
                            'name' => 'Pro',
                            'price' => 50.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Respaldar la base de datos de tu servicio de gestión de restaurantes. Permite 30 respaldos y Restauraciónes ilimitadas',
                            ],
                            'functions' => [
                                'backup_limit' => 30,
                                'restore' => -1,
                            ],
                            'discount_per_year' => 5,
                        ],
                        [
                            'name' => 'Ultra',
                            'price' => 120.00,
                            'currency' => 'EUR',
                            'type_of_payment' => 'simgle_payment_for_service',
                            'characteristics' => [
                                'Respaldar la base de datos de tu servicio de gestión de restaurantes. Permite respaldos y Restauraciones ilimitadas',
                            ],
                            'functions' => [
                                'backup_limit' => -1,
                                'restore' => -1,
                            ],
                            'discount_per_year' => 5,
                        ],
                    ],
                ],
                'billing_cycle' => ["1 month"],
                'trial_period' => false,
                'trial_duration' => 0,
                'is_test_instance' => false,
                'data' => [
                    "documentation" => null,
                ]
            ],
        ];

        foreach ($services as $serviceData) {
            // Asegúrate de que el modelo Service tenga los casts correctos para 'plan' y 'data' (json)
            // y para 'billing_cycle' (array) si lo almacenas como JSON.
            Service::updateOrCreate(
                ['name' => $serviceData['name']], // Atributos para buscar (el identificador único)
                $serviceData // Valores para actualizar o crear
            );
        }

        $this->command->info('Servicios agregados/actualizados exitosamente.');
    }
}
