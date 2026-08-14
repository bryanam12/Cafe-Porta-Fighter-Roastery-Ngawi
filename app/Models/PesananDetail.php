<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PesananDetail extends Model
{
    use HasFactory;
    protected $table = 'pesanan_detail';
    protected $fillable = [
        'pesanan_id', 'kode_produk', 'nama_produk',
        'harga_satuan', 'jumlah', 'subtotal', 'metode_pembayaran',
        'nominal_bayar', 'kembalian',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(PesananModel::class, 'pesanan_id');
    }
}
