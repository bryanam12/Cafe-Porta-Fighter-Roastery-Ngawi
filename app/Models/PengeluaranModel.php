<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengeluaranModel extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kodeBelanja',
        'tanggal',
        'namaBarang',
        'kodeSupplier',
        'jumlahBeli',
        'harga',
        'totalHarga'
    ];

    // Relasi ke model Barang
    public function barang() // Ganti nama relasi dari stok() ke barang()
    {
        return $this->belongsTo(StokModel::class, 'namaBarang', 'id');
        // Asumsi bahwa namaBarang di tabel pengeluaran menyimpan ID dari stok
    }

    // Relasi ke model Supplier
    public function supplier()
    {
        return $this->belongsTo(SupplierModel::class, 'kodeSupplier', 'id');
    }


    // Hitung total harga sebelum disimpan
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Generate kodeBelanja
            $latest = self::where('kodeBelanja', 'like', 'BL%')
                        ->orderByRaw('CAST(SUBSTRING(kodeBelanja, 3) AS UNSIGNED) DESC')
                        ->first();

            $nextNumber = $latest ? (int) substr($latest->kodeBelanja, 2) + 1 : 1;
            $model->kodeBelanja = 'BL' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // Hitung total harga TANPA dikali 100
            $model->totalHarga = $model->jumlahBeli * $model->harga;
        });

        static::updating(function ($model) {
            // Hitung total harga TANPA dikali 100
            $model->totalHarga = $model->jumlahBeli * $model->harga;
        });
    }
}
