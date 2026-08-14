<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class KategoriModel extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kodeKategori',
        'kategoriProduk'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->kodeKategori)) {
                $model->kodeKategori = null; // Biarkan trigger yang mengisi
            }
        });
    }

    public function produk()
    {
        return $this->hasMany(ProdukModel::class, 'kategori', 'kodeKategori');
    }

    public static function getNextKodeKategori(): string
    {
        $lastCode = DB::table('kategori')
            ->select(DB::raw("MAX(SUBSTRING(kodeKategori, 3)) as last_code"))
            ->value('last_code');

        $nextNumber = (int)$lastCode + 1;
        return 'KT' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
