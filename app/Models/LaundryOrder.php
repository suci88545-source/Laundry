<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaundryOrder extends Model
{
    protected $fillable = [
    'kode_transaksi',
    'tanggal_masuk',
    'nama_pelanggan',
    'nama_petugas',
    'paket',
    'berat',
    'total',
    'status_pembayaran',
    'tanggal_pembayaran',
    'status_cucian',
    'estimasi_selesai',
    'keterangan',
    'category_id',
    'lampiran',
];

public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

}
