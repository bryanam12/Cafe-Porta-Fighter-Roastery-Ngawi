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
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('kodeProduk', 5)->unique(); // Format: MN001
            $table->string('kategori', 50);
            $table->string('namaProduk', 100);
            $table->decimal('harga', 10, 2); // 10 digit total, 2 digit decimal
            $table->timestamps();
        });

        // Membuat trigger untuk auto-generate kodeProduk
        DB::unprepared('
            CREATE TRIGGER generate_kode_produk BEFORE INSERT ON produk
            FOR EACH ROW
            BEGIN
                DECLARE next_id INT;
                SET next_id = (SELECT IFNULL(MAX(SUBSTRING(kodeProduk, 3)), 0) + 1 FROM produk);
                SET NEW.kodeProduk = CONCAT("MN", LPAD(next_id, 3, "0"));
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS generate_kode_produk');
        Schema::dropIfExists('produk');
    }
};
