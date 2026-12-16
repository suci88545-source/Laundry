<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaundryController extends Controller
{
    private function dataPesanan(): array
    {
        return [
            1 => [
                'id' => 1,
                'kode_transaksi' => 'LDY001',
                'tanggal' => '2026-12-15',
                'nama_pelanggan' => 'Dinda',
                'paket' => 'Reguler',
                'berat' => 3,
                'total' => 21000,
                'status' => 'Diproses',
                'keterangan' => 'Cucian sedang dalam proses pencucian'
            ],

            2 => [
                'id' => 2,
                'kode_transaksi' => 'LDY002',
                'tanggal' => '2026-12-15',
                'nama_pelanggan' => 'Madha',
                'paket' => 'Express',
                'berat' => 2,
                'total' => 20000,
                'status' => 'Selesai',
                'keterangan' => 'Cucian sudah selesai dan siap diambil'
            ],

            3 => [
                'id' => 3,
                'kode_transaksi' => 'LDY003',
                'tanggal' => '2026-12-15',
                'nama_pelanggan' => 'Nafila',
                'paket' => 'Reguler',
                'berat' => 5,
                'total' => 35000,
                'status' => 'Menunggu',
                'keterangan' => 'Pesanan menunggu antrean pencucian'
            ],
        ];
    }

    public function index()
    {
        $pesanan = array_values($this->dataPesanan());

        return view('laundry.index', compact('pesanan'));
    }

    public function show($id)
    {
        $pesanan = $this->dataPesanan()[$id] ?? null;

        return view('laundry.show', compact('pesanan'));
    }
}