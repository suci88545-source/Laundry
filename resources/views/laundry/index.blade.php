
@extends('layouts.app')

@section('title', 'Daftar Pesanan Laundry')

@section('content')

<div class="container">
    <h1>Daftar Pesanan Laundry</h1>

    {{-- Tombol Tambah: Admin dan Owner --}}
    @can('create-orders')
        <a href="{{ route('pesanan.create') }}">
            + Tambah Pesanan
        </a>
    @endcan

    <br><br>

    @if (session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Nama Pelanggan</th>
                <th>Petugas</th>
                <th>Paket</th>
                <th>Berat</th>
                <th>Total</th>
                <th>Pembayaran</th>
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
                    <td>{{ $item->nama_petugas }}</td>
                    <td>{{ $item->paket }}</td>
                    <td>{{ $item->berat }} kg</td>
                    <td>
                        Rp {{ number_format($item->total, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->status_pembayaran }}</td>
                    <td>{{ $item->status_cucian }}</td>

                    <td>
                        {{-- Detail: Admin dan Owner --}}
                        <a href="{{ route('pesanan.show', $item->id) }}">
                            Detail
                        </a>


{{-- Form update status: Admin dan Owner --}}
@can('update-order-status')
    <form action="{{ route('pesanan.status.update', $item->id) }}"
          method="POST"
          style="margin-top: 8px;">
        @csrf
        @method('PUT')

        <select name="status_cucian" required>
            <option value="Menunggu"
                {{ $item->status_cucian == 'Menunggu' ? 'selected' : '' }}>
                Menunggu
            </option>

            <option value="Diproses"
                {{ $item->status_cucian == 'Diproses' ? 'selected' : '' }}>
                Diproses
            </option>

            <option value="Selesai"
                {{ $item->status_cucian == 'Selesai' ? 'selected' : '' }}>
                Selesai
            </option>

            <option value="Sudah Diambil"
                {{ $item->status_cucian == 'Sudah Diambil' ? 'selected' : '' }}>
                Sudah Diambil
            </option>
        </select>

        <button type="submit">Update Status</button>
    </form>
@endcan


                        {{-- Edit dan Hapus: Owner saja --}}
                        @can('manage-orders')
                            |
                            <a href="{{ route('pesanan.edit', $item->id) }}">
                                Edit
                            </a>

                            |

                            <form action="{{ route('pesanan.destroy', $item->id) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        @endcan
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="10">
                        Belum ada pesanan laundry.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
