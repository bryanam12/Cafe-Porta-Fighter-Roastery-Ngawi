<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StokModel;
use App\Models\ProdukModel;
use App\Models\PesananModel;
use App\Models\KategoriModel;
use App\Models\SupplierModel;
use Illuminate\Database\Seeder;
use App\Models\PengeluaranModel;
use App\Models\PesananDetail;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call seeder classes using $this->call()
        $this->call([
            UserSeeder::class,
        ]);

        // Create factory data directly (tidak menggunakan $this->call())
        SupplierModel::factory(10)->create();
        StokModel::factory(20)->create();
        KategoriModel::factory(6)->create();
        ProdukModel::factory(30)->create();
        PengeluaranModel::factory(50)->create();
        PesananModel::factory(50)->create();
        PesananDetail::factory(150)->create();
    }
}