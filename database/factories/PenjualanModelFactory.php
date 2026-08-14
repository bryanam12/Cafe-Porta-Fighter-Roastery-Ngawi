<?php

namespace Database\Factories;

use App\Models\ProdukModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenjualanModelFactory extends Factory
{
    public function definition(): array
    {
        $produk = ProdukModel::inRandomOrder()->first();
        $jumlahPesanan = $this->faker->numberBetween(1, 5);
        $hargaSatuan = $produk?->harga ?? 15000;
        $totalHarga = $jumlahPesanan * $hargaSatuan;

        return [
            'kodeTransaksi' => 'TRX' . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'namaPembeli' => $this->faker->name(),
            'produk_id' => $produk?->id,
            'jumlahPesanan' => $jumlahPesanan,
            'harga_satuan' => $hargaSatuan,
            'totalHarga' => $totalHarga,
        ];
    }
}