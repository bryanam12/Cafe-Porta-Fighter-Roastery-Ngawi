<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukModelFactory extends Factory
{
    public function definition(): array
    {
        $kategori = $this->faker->randomElement(['Makanan Utama', 'Minuman', 'Appetizer', 'Dessert', 'Snack']);
        
        $namaProduk = match($kategori) {
            'Makanan Utama' => $this->faker->randomElement(['Nasi Goreng', 'Mie Ayam', 'Ayam Bakar', 'Ikan Bakar', 'Sate Ayam']),
            'Minuman' => $this->faker->randomElement(['Es Teh', 'Es Jeruk', 'Kopi Hitam', 'Jus Alpukat', 'Air Mineral']),
            'Appetizer' => $this->faker->randomElement(['Kerupuk', 'Tahu Goreng', 'Tempe Goreng', 'Lumpia', 'Risoles']),
            'Dessert' => $this->faker->randomElement(['Es Krim', 'Puding', 'Cake', 'Brownies', 'Donat']),
            'Snack' => $this->faker->randomElement(['Pisang Goreng', 'Singkong Goreng', 'Kacang', 'Keripik', 'Popcorn']),
            default => 'Produk Spesial'
        };

        return [
            'kodeProduk' => 'MN' . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'kategori' => $kategori,
            'namaProduk' => $namaProduk,
            'harga' => $this->faker->numberBetween(5000, 50000),
        ];
    }
}