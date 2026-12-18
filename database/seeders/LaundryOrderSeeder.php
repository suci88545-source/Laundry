<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaundryOrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('laundry_orders')->updateOrInsert(
            ['kode_transaksi' => 'LDY001'],
            [
                'tanggal_masuk' => '2026-12-18 08:00:00',
                'nama_pelanggan' => 'Dinda',
                'nama_petugas' => 'Admin 1',
                'paket' => 'Express',
                'berat' => 3.00,
                'total' => 30000,
                'status_pembayaran' => 'Lunas',
                'tanggal_pembayaran' => '2026-12-18 08:15:00',
                'status_cucian' => 'Diproses',
                'estimasi_selesai' => '2026-12-18 11:15:00',
                'keterangan' => 'Paket express',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        DB::table('laundry_orders')->updateOrInsert(
            ['kode_transaksi' => 'LDY002'],
            [
                'tanggal_masuk' => '2026-12-18 09:00:00',
                'nama_pelanggan' => 'Madha',
                'nama_petugas' => 'Admin 2',
                'paket' => 'Reguler',
                'berat' => 2.00,
                'total' => 20000,
                'status_pembayaran' => 'Belum Dibayar',
                'tanggal_pembayaran' => null,
                'status_cucian' => 'Menunggu',
                'estimasi_selesai' => null,
                'keterangan' => 'Menunggu pembayaran',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        DB::table('laundry_orders')->updateOrInsert(
            ['kode_transaksi' => 'LDY003'],
            [
                'tanggal_masuk' => '2026-12-18 10:00:00',
                'nama_pelanggan' => 'Nafila',
                'nama_petugas' => 'Admin 1',
                'paket' => 'Reguler',
                'berat' => 5.00,
                'total' => 35000,
                'status_pembayaran' => 'Lunas',
                'tanggal_pembayaran' => '2026-12-18 10:10:00',
                'status_cucian' => 'Selesai',
                'estimasi_selesai' => '2026-12-19 10:00:00',
                'keterangan' => 'Cucian sudah selesai',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}