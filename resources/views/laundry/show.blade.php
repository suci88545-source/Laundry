
@extends('layouts.app')

@section('title', 'Detail Pesanan Laundry')

@section('content')

    <h1>Detail Pesanan Laundry</h1>

    @if ($pesanan)
        <p><strong>Kode Transaksi:</strong> {{ $pesanan['kode_transaksi'] }}</p>
        <p><strong>Tanggal:</strong> {{ $pesanan['tanggal'] }}</p>
        <p><strong>Nama Pelanggan:</strong> {{ $pesanan['nama_pelanggan'] }}</p>
        <p><strong>Paket:</strong> {{ $pesanan['paket'] }}</p>
        <p><strong>Berat:</strong> {{ $pesanan['berat'] }} Kg</p>
        <p><strong>Total:</strong> Rp {{ number_format($pesanan['total'], 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ $pesanan['status'] }}</p>
        <p><strong>Keterangan:</strong> {{ $pesanan['keterangan'] }}</p>
    @else
        <p>Pesanan tidak ditemukan.</p>
    @endif

    <a href="{{ route('pesanan.index') }}">
        Kembali ke daftar pesanan
    </a>

@endsection
