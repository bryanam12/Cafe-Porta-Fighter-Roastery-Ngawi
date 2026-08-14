<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KategoriModelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kodeKategori' => 'KT' . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'kategoriProduk' => $this->faker->randomElement([
                'Makanan Utama', 'Minuman', 'Appetizer', 'Dessert', 'Snack', 'Breakfast'
            ]),
        ];
    }
}