<?php

namespace Database\Factories;

use App\Enums\Ask;
use App\Enums\OrderType;
use App\Enums\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Branch;
use App\Models\DiningTable;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $user = User::where('status', 5)->pluck('id')->toArray();
        $waiter = User::where('status', 5)->pluck('id')->toArray();
        $branch = Branch::where('status', 5)->pluck('id')->toArray();
        $diningTable = DiningTable::where('status', 5)->pluck('id')->toArray();
        return [
            'order_serial_no' => $this->faker->unique()->randomNumber(8),
            'token' => $this->faker->uuid,
            'user_id' => $this->faker->randomElement($user),
            'branch_id' => $this->faker->randomElement($branch),
            'subtotal' => $this->faker->randomFloat(2, 10, 1000),
            'discount' => $this->faker->randomFloat(2, 0, 100),
            'delivery_charge' => $this->faker->randomFloat(2, 0, 50),
            'total_tax' => $this->faker->randomFloat(2, 0, 200),
            'total' => $this->faker->randomFloat(2, 50, 1500),
            'order_type' => $this->faker->randomElement([OrderType::DELIVERY, OrderType::TAKEAWAY, OrderType::POS, OrderType::DINING_TABLE]),
            'order_datetime' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'delivery_time' => $this->faker->time('H:i'),
            'preparation_time' => $this->faker->randomNumber(2),
            'is_advance_order' => $this->faker->randomElement([Ask::YES, Ask::NO]),
            'payment_method' => $this->faker->randomElement([PaymentGateway::CARD, PaymentGateway::CASH_ON_DELIVERY, PaymentGateway::CREDIT, PaymentGateway::CART_VIRTIAL, PaymentGateway::GOOGLE_PAY]),
            'payment_status' => $this->faker->randomElement([PaymentStatus::PAID, PaymentStatus::UNPAID]),
            'status' => $this->faker->randomNumber(1),
            'dining_table_id' => $this->faker->randomElement($diningTable),
            'delivery_boy_id' => $this->faker->randomNumber(),
            'reason' => $this->faker->sentence,
            'source' => $this->faker->word,
            'origin' => $this->faker->randomNumber(1),
            'waiter_id' => $this->faker->randomElement($waiter),
            'food_preparation_time' => $this->faker->randomNumber(2),
        ];
    }
}
