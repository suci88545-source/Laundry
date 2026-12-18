<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];
}