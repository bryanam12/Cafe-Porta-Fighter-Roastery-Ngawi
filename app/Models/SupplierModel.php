<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierModel extends Model
{
    use HasFactory;

    protected $table = 'supplier';

    protected $primaryKey = 'id';

    protected $fillable = [
        'kodeSupplier',
        'namaSupplier',
        'alamat',
        'kontak',
        'barang'
    ];

    public function stoks()
    {
        return $this->hasMany(StokModel::class, 'kodeSupplier', 'kodeSupplier');
    }

    public function pengeluaran()
    {
        return $this->hasMany(PengeluaranModel::class, 'kodeSupplier');
    }



    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['namaSupplier'] ?? false, function($query, $namaSupplier) {
            return $query->where('namaSupplier', 'like', '%'.$namaSupplier.'%');
        });

        $query->when($filters['barang'] ?? false, function($query, $barang) {
            return $query->where('barang', 'like', '%'.$barang.'%');
        });
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Generate kodeSupplier with format SP followed by 3 digits
            $latestSupplier = self::orderBy('id', 'desc')->first();
            $nextId = $latestSupplier ? $latestSupplier->id + 1 : 1;
            $model->kodeSupplier = 'SP' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        });
    }
}
