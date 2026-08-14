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
         Schema::create('stok', function (Blueprint $table) {
            $table->id();
            $table->string('kodeBarang', 5)->unique();
            $table->string('namaBarang');
            $table->integer('jumlah')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->string('satuan', 20);
            $table->string('kodeSupplier', 20)->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('kodeSupplier')
                  ->references('kodeSupplier')
                  ->on('supplier')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok');
    }
};
