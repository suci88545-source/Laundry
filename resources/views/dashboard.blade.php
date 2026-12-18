
@extends('layouts.app')

@section('title', 'Dashboard LaundryBook')

@section('content')

    <h1>Dashboard LaundryBook</h1>

    <p>Selamat datang di Sistem Pembukuan Laundry.</p>

    <p>
        Aplikasi ini digunakan untuk membantu pengelolaan
        transaksi, pembayaran, dan status cucian pelanggan.
    </p>

    @auth
        <div>
            <h3>Informasi Akun</h3>

            <p>
                Nama: {{ Auth::user()->name }}
            </p>

            <p>
                Role: {{ ucfirst(Auth::user()->role) }}
            </p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    @endauth

    <h3>Menu Utama</h3>

    <ul>
        <li>
            <a href="{{ route('pesanan.index') }}">
                Pesanan Laundry
            </a>
        </li>
    </ul>

    @can('create-orders')
        <p>
            <a href="{{ route('pesanan.create') }}">
                + Tambah Pesanan
            </a>
        </p>
    @endcan

@endsection
