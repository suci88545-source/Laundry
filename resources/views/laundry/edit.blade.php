
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Pesanan Laundry</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <strong>Periksa kembali data yang kamu masukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pesanan.update', $pesanan->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Pelanggan</label><br>
            <input type="text" name="nama_pelanggan"
                value="{{ old('nama_pelanggan', $pesanan->nama_pelanggan) }}" required>
            @error('nama_pelanggan')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Nama Petugas</label><br>
            <input type="text" name="nama_petugas"
                value="{{ old('nama_petugas', $pesanan->nama_petugas) }}" required>
            @error('nama_petugas')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Paket Laundry</label><br>
            <select name="paket" required>
                <option value="Reguler"
                    {{ old('paket', $pesanan->paket) == 'Reguler' ? 'selected' : '' }}>
                    Reguler
                </option>
                <option value="Express"
                    {{ old('paket', $pesanan->paket) == 'Express' ? 'selected' : '' }}>
                    Express
                </option>
            </select>
            @error('paket')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        {{-- Kategori Laundry --}}
        <div>
            <label>Kategori Laundry</label><br>
            <select name="category_id">
                <option value="">-- Pilih Kategori --</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $pesanan->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Berat (kg)</label><br>
            <input type="number" name="berat" step="0.01" min="0.1"
                value="{{ old('berat', $pesanan->berat) }}" required>
            @error('berat')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Total Harga (Rp)</label><br>
            <input type="number" name="total" min="0"
                value="{{ old('total', $pesanan->total) }}" required>
            @error('total')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Status Pembayaran</label><br>
            <select name="status_pembayaran" required>
                <option value="Belum Dibayar"
                    {{ old('status_pembayaran', $pesanan->status_pembayaran) == 'Belum Dibayar' ? 'selected' : '' }}>
                    Belum Dibayar
                </option>
                <option value="Lunas"
                    {{ old('status_pembayaran', $pesanan->status_pembayaran) == 'Lunas' ? 'selected' : '' }}>
                    Lunas
                </option>
            </select>
            @error('status_pembayaran')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Status Cucian</label><br>
            <select name="status_cucian" required>
                @foreach (['Menunggu', 'Diproses', 'Selesai', 'Sudah Diambil'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status_cucian', $pesanan->status_cucian) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            @error('status_cucian')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <div>
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4">{{ old('keterangan', $pesanan->keterangan) }}</textarea>
            @error('keterangan')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        {{-- Lampiran --}}
        <div>
            <label>Lampiran Saat Ini</label><br>

            @if ($pesanan->lampiran)
                <a href="{{ asset('storage/' . $pesanan->lampiran) }}"
                   target="_blank">
                    Lihat Lampiran Sebelumnya
                </a>
            @else
                <p>Belum ada lampiran.</p>
            @endif
        </div>
        <br>

        <div>
            <label>Upload Lampiran Baru</label><br>
            <input type="file"
                   name="lampiran"
                   accept=".jpg,.jpeg,.png,.pdf">

            <small>
                Format JPG, JPEG, PNG, atau PDF. Maksimal 5 MB.
                Kosongkan jika tidak ingin mengganti lampiran lama.
            </small>

            @error('lampiran')
                <div style="color:red">{{ $message }}</div>
            @enderror
        </div>
        <br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('pesanan.index') }}">Batal</a>
    </form>
</div>
@endsection
