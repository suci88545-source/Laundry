
@extends('layouts.app')

@section('title', 'Detail Pesanan Laundry')

@section('content')
<div class="container">
    <h1>Detail Pesanan Laundry</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Kode Transaksi</th>
            <td>{{ $pesanan->kode_transaksi }}</td>
        </tr>
        <tr>
            <th>Tanggal Masuk</th>
            <td>{{ $pesanan->tanggal_masuk }}</td>
        </tr>
        <tr>
            <th>Nama Pelanggan</th>
            <td>{{ $pesanan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <th>Nama Petugas</th>
            <td>{{ $pesanan->nama_petugas }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $pesanan->category->nama ?? '-' }}</td>
        </tr>
        <tr>
            <th>Paket</th>
            <td>{{ $pesanan->paket }}</td>
        </tr>
        <tr>
            <th>Berat</th>
            <td>{{ $pesanan->berat }} kg</td>
        </tr>
        <tr>
            <th>Total</th>
            <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Status Pembayaran</th>
            <td>{{ $pesanan->status_pembayaran }}</td>
        </tr>
        <tr>
            <th>Tanggal Pembayaran</th>
            <td>{{ $pesanan->tanggal_pembayaran ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status Cucian</th>
            <td>{{ $pesanan->status_cucian }}</td>
        </tr>
        <tr>
            <th>Estimasi Selesai</th>
            <td>{{ $pesanan->estimasi_selesai ?? '-' }}</td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td>{{ $pesanan->keterangan ?? '-' }}</td>
        </tr>
        <tr>
            <th>Lampiran</th>
            <td>
                @if ($pesanan->lampiran)
                    <a href="{{ asset('storage/' . $pesanan->lampiran) }}" target="_blank">
                        Lihat Lampiran
                    </a>
                @else
                    Tidak ada lampiran
                @endif
            </td>
        </tr>
    </table>

    <br>

    <a href="{{ route('pesanan.index') }}">
        Kembali ke Daftar Pesanan
    </a>

    @can('manage-orders')
        |
        <a href="{{ route('pesanan.edit', $pesanan->id) }}">
            Edit Pesanan
        </a>
    @endcan
</div>
@endsection