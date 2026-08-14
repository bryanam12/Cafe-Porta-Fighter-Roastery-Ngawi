<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pesanan')->unique();
            $table->string('nama_pemesan');
            $table->string('nama_kasir')->nullable();
            $table->decimal('total_harga', 12, 2);
            $table->decimal('diskon', 5, 2)->default(0);
            $table->decimal('total_akhir', 12, 2);
            $table->enum('metode_pembayaran', ['cash', 'qris']);
            $table->decimal('nominal_bayar', 12, 2)->nullable();
            $table->decimal('kembalian', 12, 2)->nullable();
            
            $table->timestamps();
        });

        Schema::create('pesanan_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->onDelete('cascade');
            $table->string('kode_produk');
            $table->string('nama_produk');
            $table->decimal('harga_satuan', 10, 2);
            $table->integer('jumlah');
            $table->decimal('subtotal', 12, 2);
            $table->enum('metode_pembayaran', ['cash', 'qris']);
            $table->decimal('nominal_bayar', 12, 2)->nullable();
            $table->decimal('kembalian', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pesanan_detail');
        Schema::dropIfExists('pesanan');
    }
};
