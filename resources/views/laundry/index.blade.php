
@extends('layouts.app')

@section('title', 'Daftar Pesanan Laundry')

@section('content')

    <h1>Daftar Pesanan Laundry</h1>

    <p>Berikut adalah daftar transaksi pelanggan LaundryBook.</p>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Paket</th>
                <th>Berat (Kg)</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pesanan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['kode_transaksi'] }}</td>
                    <td>{{ $item['tanggal'] }}</td>
                    <td>{{ $item['nama_pelanggan'] }}</td>
                    <td>{{ $item['paket'] }}</td>
                    <td>{{ $item['berat'] }} Kg</td>
                    <td>Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
                    <td>{{ $item['status'] }}</td>
                    <td>
                        <a href="{{ route('pesanan.show', $item['id']) }}">
                            Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Total pesanan: {{ count($pesanan) }} transaksi</p>

@endsection
