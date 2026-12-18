
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Pesanan Laundry</h1>

    <a href="{{ route('pesanan.create') }}">
        + Tambah Pesanan
    </a>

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
                    <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                    <td>{{ $item->status_pembayaran }}</td>
                    <td>{{ $item->status_cucian }}</td>
                    <td>
                        <a href="{{ route('pesanan.show', $item->id) }}">
                            Detail
                        </a>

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
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Belum ada pesanan laundry.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
