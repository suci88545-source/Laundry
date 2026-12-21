
@extends('layouts.app')

@section('title', 'Dashboard LaundryBook')

@section('content')

@php
    use App\Models\LaundryOrder;

    $totalPesanan = LaundryOrder::count();

    $menunggu = LaundryOrder::where(
        'status_cucian', 'Menunggu'
    )->count();

    $diproses = LaundryOrder::where(
        'status_cucian', 'Diproses'
    )->count();

    $selesai = LaundryOrder::where(
        'status_cucian', 'Selesai'
    )->count();

    $belumDibayar = LaundryOrder::where(
        'status_pembayaran', 'Belum Dibayar'
    )->count();

    $totalPendapatan = LaundryOrder::where(
        'status_pembayaran', 'Lunas'
    )->sum('total');

    $pesananTerbaru = LaundryOrder::latest()
        ->take(5)
        ->get();
@endphp

<div class="dashboard-heading">
    <div>
        <h1>
            @if(auth()->user()->role === 'owner')
                Dashboard Owner
            @else
                Dashboard Admin
            @endif
        </h1>

        <p style="color:#8290a3;">
            Selamat datang, {{ auth()->user()->name }}!
            Berikut ringkasan LaundryBook.
        </p>
    </div>

    <span class="role-badge">
        {{ strtoupper(auth()->user()->role) }}
    </span>
</div>

{{-- STATISTIK UTAMA --}}

<div class="stats-grid">

    <div class="stat-card">
        <p>Total Pesanan</p>
        <h3>{{ $totalPesanan }}</h3>
        <small>Seluruh transaksi laundry</small>
    </div>

    <div class="stat-card">
        <p>Menunggu</p>
        <h3>{{ $menunggu }}</h3>
        <small>Pesanan belum diproses</small>
    </div>

    <div class="stat-card">
        <p>Sedang Diproses</p>
        <h3>{{ $diproses }}</h3>
        <small>Pesanan dalam pengerjaan</small>
    </div>

    <div class="stat-card">
        <p>Selesai</p>
        <h3>{{ $selesai }}</h3>
        <small>Pesanan telah selesai dicuci</small>
    </div>

</div>

{{-- KHUSUS OWNER --}}

@if(auth()->user()->role === 'owner')

    <div class="card" style="margin-bottom:25px;">
        <h2>Ringkasan Keuangan</h2>

        <div class="stats-grid">

            <div class="stat-card">
                <p>Total Pendapatan Lunas</p>
                <h3 style="font-size:22px;">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </h3>
            </div>

            <div class="stat-card">
                <p>Belum Dibayar</p>
                <h3>{{ $belumDibayar }}</h3>
                <small>Transaksi belum lunas</small>
            </div>

        </div>
    </div>

    <div class="card" style="margin-bottom:25px;">
        <h2>Menu Pengelolaan Owner</h2>
        <p style="color:#8290a3;">
            Owner memiliki akses penuh untuk mengelola pesanan laundry.
        </p>

        <a href="{{ route('pesanan.index') }}"
           class="btn btn-primary">
            Kelola Semua Pesanan →
        </a>
    </div>

@else

    {{-- KHUSUS ADMIN --}}

    <div class="card" style="margin-bottom:25px;">
        <h2>Menu Operasional Admin</h2>

        <p style="color:#8290a3;">
            Kelola transaksi pelanggan dan pantau proses laundry.
        </p>

        <a href="{{ route('pesanan.create') }}"
           class="btn btn-primary">
            + Tambah Pesanan
        </a>

        <a href="{{ route('pesanan.index') }}"
           class="btn btn-light">
            Lihat Daftar Pesanan
        </a>
    </div>

@endif

{{-- PESANAN TERBARU --}}

<div class="card">

    <h2>Pesanan Terbaru</h2>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Total</th>
                    <th>Status Cucian</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesananTerbaru as $item)
                    <tr>
                        <td>{{ $item->kode_transaksi }}</td>
                        <td>{{ $item->nama_pelanggan }}</td>
                        <td>{{ $item->paket }}</td>
                        <td>
                            Rp {{ number_format($item->total, 0, ',', '.') }}
                        </td>
                        <td>{{ $item->status_cucian }}</td>
                        <td>
                            <a href="{{ route('pesanan.show', $item->id) }}"
                               class="btn btn-light">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada pesanan laundry.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <br>

    <a href="{{ route('pesanan.index') }}"
       class="btn btn-primary">
        Lihat Semua Pesanan
    </a>

</div>

@endsection