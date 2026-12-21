
@extends('layouts.app')

@section('title', 'Daftar Pesanan Laundry')

@section('content')

<div class="dashboard-heading">
    <div>
        <h1>Daftar Pesanan Laundry</h1>
        <p style="color:#8290a3;">
            Kelola dan pantau seluruh transaksi laundry.
        </p>
    </div>

    @can('create-orders')
        <a href="{{ route('pesanan.create') }}" class="btn btn-primary">
            + Tambah Pesanan
        </a>
    @endcan
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- PENCARIAN DAN FILTER --}}

<div class="card" style="margin-bottom:20px;">

    <form action="{{ route('pesanan.index') }}" method="GET">

        <div style="display:grid;grid-template-columns:2fr 1fr auto auto;gap:12px;align-items:end;">

            <div>
                <label>Cari Pesanan</label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Kode transaksi, pelanggan, petugas..."
                    style="margin-bottom:0;"
                >
            </div>

            <div>
                <label>Filter Kategori</label>
                <select name="category_id" style="margin-bottom:0;">
                    <option value="">Semua Kategori</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            <a href="{{ route('pesanan.index') }}" class="btn btn-light">
                Reset
            </a>

        </div>

    </form>

</div>

{{-- TABEL PESANAN --}}

<div class="table-wrapper">

    <div style="margin-bottom:18px;">
        <h2>Data Transaksi</h2>
        <p style="color:#8290a3;">
            Menampilkan {{ $pesanan->count() }} data pada halaman ini.
        </p>
    </div>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Pelanggan</th>
                <th>Petugas</th>
                <th>Kategori</th>
                <th>Paket</th>
                <th>Berat</th>
                <th>Total</th>
                <th>Pembayaran</th>
                <th>Status Cucian</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            @forelse($pesanan as $item)

                <tr>
                    <td>{{ $pesanan->firstItem() + $loop->index }}</td>

                    <td>
                        <strong>{{ $item->kode_transaksi }}</strong>
                    </td>

                    <td>{{ $item->nama_pelanggan }}</td>

                    <td>{{ $item->nama_petugas }}</td>

                    <td>
                        {{ $item->category->nama ?? '-' }}
                    </td>

                    <td>{{ $item->paket }}</td>

                    <td>{{ $item->berat }} kg</td>

                    <td>
                        Rp {{ number_format($item->total, 0, ',', '.') }}
                    </td>

                    <td>
                        @if($item->status_pembayaran === 'Lunas')
                            <span class="status-badge status-paid">
                                Lunas
                            </span>
                        @else
                            <span class="status-badge status-unpaid">
                                Belum Dibayar
                            </span>
                        @endif
                    </td>

                    <td>
                        @if($item->status_cucian === 'Selesai')
                            <span class="status-badge status-done">
                                Selesai
                            </span>
                        @elseif($item->status_cucian === 'Diproses')
                            <span class="status-badge status-process">
                                Diproses
                            </span>
                        @else
                            <span class="status-badge status-wait">
                                {{ $item->status_cucian }}
                            </span>
                        @endif
                    </td>

                    <td>
                        <div style="display:flex;gap:5px;flex-wrap:wrap;">

                            <a href="{{ route('pesanan.show', $item->id) }}"
                               class="btn btn-light">
                                Detail
                            </a>

                            @can('manage-orders')
                                <a href="{{ route('pesanan.edit', $item->id) }}"
                                   class="btn btn-warning">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('pesanan.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            @endcan

                        </div>

                        @can('update-order-status')
                            <form
                                action="{{ route('pesanan.status.update', $item->id) }}"
                                method="POST"
                                style="margin-top:8px;"
                            >
                                @csrf
                                @method('PUT')

                                <select name="status_cucian"
                                        style="margin:0 0 5px;min-width:130px;">
                                    @foreach(['Menunggu', 'Diproses', 'Selesai', 'Sudah Diambil'] as $status)
                                        <option
                                            value="{{ $status }}"
                                            {{ $item->status_cucian === $status ? 'selected' : '' }}
                                        >
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>

                                <button type="submit" class="btn btn-success">
                                    Update Status
                                </button>
                            </form>
                        @endcan

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="11" style="text-align:center;padding:30px;">
                        Belum ada data pesanan laundry.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

    <div style="margin-top:20px;">
        {{ $pesanan->links() }}
    </div>

</div>

@endsection
