<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProdukModel extends Model
{
    use HasFactory;
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kodeProduk',
        'kategori',
        'namaProduk',
        'harga'
    ];

    /**
     * The "booting" method of the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Untuk memastikan kodeProduk tidak diisi manual
        static::creating(function ($model) {
            if (empty($model->kodeProduk)) {
                // Biarkan trigger yang mengisi
                $model->kodeProduk = null;
            }
        });
    }

    /**
     * Get next available kodeProduk (untuk keperluan testing/form)
     */
    public static function getNextKodeProduk(): string
    {
        $lastCode = DB::table('produk')
            ->select(DB::raw("MAX(SUBSTRING(kodeProduk, 3)) as last_code"))
            ->value('last_code');

        $nextNumber = (int)$lastCode + 1;
        return 'MN' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Scope untuk pencarian berdasarkan kode
     */
    public function scopeByKode($query, $kode)
    {
        return $query->where('kodeProduk', $kode);
    }

    public function kategoriRelasi()
    {
        return $this->belongsTo(KategoriModel::class, 'kategori', 'kodeKategori');
    }

    /**
     * Format harga untuk display
     */
    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
