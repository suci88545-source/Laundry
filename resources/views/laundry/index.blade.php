
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Pesanan Laundry</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Paket</th>
                <th>Berat</th>
                <th>Total</th>
                <th>Status Cucian</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($pesanan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_transaksi }}</td>
                    <td>{{ $item->nama_pelanggan }}</td>
                    <td>{{ $item->paket }}</td>
                    <td>{{ $item->berat }} kg</td>
                    <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                    <td>{{ $item->status_cucian }}</td>
                    <td>
                        <a href="{{ route('pesanan.show', $item->id) }}">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada pesanan laundry.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
