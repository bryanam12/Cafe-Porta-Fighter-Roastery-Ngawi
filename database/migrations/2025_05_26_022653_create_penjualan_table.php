// database/migrations/[timestamp]_create_transaksi_table.php<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->string('kodeTransaksi')->unique();
            $table->string('namaPembeli');
            $table->foreignId('produk_id')->constrained('produk');
            $table->integer('jumlahPesanan');
            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('totalHarga', 10, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('penjualan');
    }
};
