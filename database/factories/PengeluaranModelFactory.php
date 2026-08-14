<?php

namespace Database\Factories;

use App\Models\StokModel;
use App\Models\SupplierModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class PengeluaranModelFactory extends Factory
{
    public function definition(): array
    {
        $jumlahBeli = $this->faker->numberBetween(10, 100);
        $harga = $this->faker->numberBetween(1000, 50000);
        $totalHarga = $jumlahBeli * $harga;

        return [
            'kodeBelanja' => 'BLJ' . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'tanggal' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'namaBarang' => StokModel::inRandomOrder()->first()?->id,
            'kodeSupplier' => SupplierModel::inRandomOrder()->first()?->id,
            'jumlahBeli' => $jumlahBeli,
            'harga' => $harga,
            'totalHarga' => $totalHarga,
        ];
    }
}