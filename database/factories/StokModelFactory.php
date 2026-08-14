<?php

namespace Database\Factories;

use App\Models\Supplier;
use App\Models\SupplierModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class StokModelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kodeBarang' => 'BR' . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'namaBarang' => $this->faker->randomElement([
                'Beras Premium', 'Minyak Goreng', 'Gula Pasir', 'Tepung Terigu', 'Garam Dapur',
                'Cabai Merah', 'Bawang Merah', 'Bawang Putih', 'Telur Ayam', 'Daging Sapi'
            ]),
            'jumlah' => $this->faker->numberBetween(10, 500),
            'stok_minimum' => $this->faker->numberBetween(5, 50),
            'satuan' => $this->faker->randomElement(['kg', 'liter', 'pcs', 'pack', 'karton']),
            'kodeSupplier' => function () {
                return SupplierModel::inRandomOrder()->first()?->kodeSupplier;
            }
        ];
    }
}