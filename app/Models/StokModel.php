<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokModel extends Model
{
    use HasFactory;

    protected $table = 'stok';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kodeBarang',
        'namaBarang',
        'jumlah',
        'stok_minimum',
        'satuan',
        'kodeSupplier'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->kodeBarang)) {
                $lastBarang = static::orderBy('id', 'desc')->first();
                $lastId = $lastBarang ? intval(substr($lastBarang->kodeBarang, 2)) : 0;
                $model->kodeBarang = 'BR' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function pengeluaran()
    {
        return $this->hasMany(PengeluaranModel::class, 'kodeBarang');
    }

    public function supplier()
    {
        return $this->belongsTo(SupplierModel::class, 'kodeSupplier', 'kodeSupplier');
    }


    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function isBelowMinimum()
    {
        return $this->jumlah < $this->stok_minimum;
    }
}
