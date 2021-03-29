<?php

namespace Database\Factories;

use App\Models\Order;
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
        return [
            'date' => date('Y-m-d'),
            'time' => $this->faker->time,
            'user_id' => $this->faker->numberBetween(1, 2),
            'lunch_id' => $this->faker->numberBetween(1, 25),
            'dessert_id' => $this->faker->numberBetween(1, 25),
            'entree_id' => $this->faker->numberBetween(1, 25),
            'drink_id' => $this->faker->numberBetween(1, 25),
            'yoghurt_id' => $this->faker->numberBetween(1, 25),
        ];
    }
}
