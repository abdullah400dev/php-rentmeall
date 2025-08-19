<?php

namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'user_id' => 1,
            'title' => fake()->name(),
            'category' => 1,
            'description' => Str::random(15),
            'pics' => json_encode(fake()->name()),
            'postcode' => '54000',
            'address' => fake()->name(),
            'item_value' => 4000,
            'rental_days' => 2,
            'day_price' => 12,
            'week_price' => 12,
            'month_price' => 12,
            'status' => 1,
        ];
    }
}
