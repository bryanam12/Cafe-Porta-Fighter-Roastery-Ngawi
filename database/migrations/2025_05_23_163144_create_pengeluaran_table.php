<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->string('kodeBelanja')->unique();
            $table->date('tanggal');
            $table->foreignId('namaBarang')->constrained('stok');
            $table->foreignId('kodeSupplier')->constrained('supplier');
            $table->integer('jumlahBeli');
            $table->decimal('harga', 12, 3)->default(0);
            $table->decimal('totalHarga', 12, 3)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
    }
};
