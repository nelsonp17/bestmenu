<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\UserCustomer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        // 1. Obtener los IDs de los UserCustomer que YA existen en la tabla 'customers' de este tenant.
        $existingTenantCustomerIds = Customer::pluck('user_customer_id')->toArray();

        // 2. Obtener TODOS los IDs de la tabla central 'user_customers'.
        $allCentralUserIds = tenancy()->central(function () {
            if(UserCustomer::count() == 0){
                UserCustomer::factory()->count(10);
            }
            return UserCustomer::pluck('id')->toArray();
        });

        // 3. Encontrar los IDs centrales que AÚN NO han sido asignados a un cliente en este tenant.
        $availableIds = array_diff($allCentralUserIds, $existingTenantCustomerIds);

        // 4. Si no hay IDs disponibles, es un error que debemos notificar.
        //    Esto evita que la factory falle silenciosamente.
        if (empty($availableIds)) {
            throw new \Exception('No hay UserCustomers disponibles para crear nuevos Customers en este tenant. Asegúrate de tener UserCustomers en la base de datos central.');
        }

        // 5. Devolver un ID aleatorio de los disponibles.
        //    Esto garantiza que nunca habrá un duplicado.
        return [
            'user_customer_id' => $this->faker->randomElement($availableIds),
        ];
    }
}
