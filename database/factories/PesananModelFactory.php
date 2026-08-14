<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PesananModelFactory extends Factory
{
    public function definition(): array
    {
        $totalHarga = $this->faker->numberBetween(20000, 200000);
        $diskon = $this->faker->numberBetween(0, 20);
        $totalAkhir = $totalHarga - ($totalHarga * $diskon / 100);
        $metodePembayaran = $this->faker->randomElement(['cash', 'qris']);
        
        $nominalBayar = null;
        $kembalian = null;
        
        if ($metodePembayaran === 'cash') {
            $nominalBayar = $totalAkhir + $this->faker->numberBetween(0, 50000);
            $kembalian = $nominalBayar - $totalAkhir;
        } else {
            $nominalBayar = $totalAkhir;
            $kembalian = 0;
        }

        return [
            'nomor_pesanan' => 'PSN' . date('Ymd') . str_pad($this->faker->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'nama_pemesan' => $this->faker->name(),
            'nama_kasir' => $this->faker->name(),
            'total_harga' => $totalHarga,
            'diskon' => $diskon,
            'total_akhir' => $totalAkhir,
            'metode_pembayaran' => $metodePembayaran,
            'nominal_bayar' => $nominalBayar,
            'kembalian' => $kembalian,
        ];
    }
}