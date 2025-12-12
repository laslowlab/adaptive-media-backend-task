<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "author_id" => rand(1, 10),
            "category_id" => rand(1, 25),
            "title" => fake()->unique()->sentence(),
            "release_date" => fake()->date(),
            "price_huf" => fake()->numberBetween(1000, 15000),
        ];
    }
}
