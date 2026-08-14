<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('kodeKategori', 5)->unique(); // Format: KT001
            $table->string('kategoriProduk', 100);
            $table->timestamps();
        });

        // Membuat trigger untuk auto-generate kodeKategori
        DB::unprepared('
            CREATE TRIGGER generate_kode_kategori BEFORE INSERT ON kategori
            FOR EACH ROW
            BEGIN
                DECLARE next_id INT;
                SET next_id = (SELECT IFNULL(MAX(SUBSTRING(kodeKategori, 3)), 0) + 1 FROM kategori);
                SET NEW.kodeKategori = CONCAT("KT", LPAD(next_id, 3, "0"));
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS generate_kode_kategori');
        Schema::dropIfExists('kategori');
    }
};
