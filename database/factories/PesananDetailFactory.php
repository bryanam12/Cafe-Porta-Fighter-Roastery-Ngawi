<?php

namespace Database\Factories;

use App\Models\ProdukModel;
use App\Models\PesananModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class PesananDetailFactory extends Factory
{
    public function definition(): array
    {
        $produk = ProdukModel::inRandomOrder()->first();
        $jumlah = $this->faker->numberBetween(1, 3);
        $hargaSatuan = $produk?->harga ?? 15000;
        $subtotal = $jumlah * $hargaSatuan;

        return [
            'pesanan_id' => PesananModel::inRandomOrder()->first()?->id,
            'kode_produk' => $produk?->kodeProduk,
            'nama_produk' => $produk?->namaProduk,
            'harga_satuan' => $hargaSatuan,
            'jumlah' => $jumlah,
            'subtotal' => $subtotal,
            'metode_pembayaran' => $this->faker->randomElement(['cash', 'qris']),
            'nominal_bayar' => $this->faker->numberBetween(10000, 100000),
            'kembalian' => $this->faker->numberBetween(0, 10000),
        ];
    }
}