<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierModelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kodeSupplier' => 'SUP' . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'namaSupplier' => $this->faker->company(),
            'alamat' => $this->faker->address(),
            'kontak' => $this->faker->phoneNumber(),
            'barang' => $this->faker->randomElement(['Bahan Makanan', 'Minuman', 'Bumbu Dapur', 'Peralatan', 'Kemasan']),
        ];
    }
}