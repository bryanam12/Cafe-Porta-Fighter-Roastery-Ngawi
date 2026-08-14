<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PesananModel extends Model
{
    use HasFactory;
    protected $table = 'pesanan';
    protected $fillable = [
        'nomor_pesanan',
        'nama_pemesan',
        'nama_kasir',
        'total_harga',
        'diskon',
        'total_akhir',
        'metode_pembayaran',
        'nominal_bayar',
        'kembalian',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(PesananDetail::class, 'pesanan_id');
    }

     protected static function boot()
    {
        parent::boot();

        // Hitung total_akhir saat membuat atau mengupdate pesanan
        static::creating(function ($model) {
            $model->hitungTotalAkhir();
        });

        static::updating(function ($model) {
            $model->hitungTotalAkhir();
        });
    }

    // Fungsi untuk menghitung total_akhir
    public function hitungTotalAkhir()
    {
        $diskon = $this->diskon ?? 0;
        $this->total_akhir = $this->total_harga - ($this->total_harga * $diskon / 100);
    }


}
