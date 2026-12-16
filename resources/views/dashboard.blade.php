
@extends('layouts.app')

@section('title', 'Dashboard LaundryBook')

@section('content')

    <h1>Dashboard LaundryBook</h1>

    <p>Selamat datang di Sistem Pembukuan Laundry.</p>

    <p>
        Aplikasi ini digunakan untuk membantu pengelolaan
        transaksi, pembayaran, dan status cucian pelanggan.
    </p>

    <h3>Menu Utama</h3>

    <ul>
        <li>
            <a href="{{ route('pesanan.index') }}">
                Pesanan Laundry
            </a>
        </li>
    </ul>

@endsection