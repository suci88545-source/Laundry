
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Pesanan Laundry</h1>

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

    <form action="{{ route('pesanan.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div>
            <label>Nama Pelanggan</label><br>
            <input type="text"
                   name="nama_pelanggan"
                   value="{{ old('nama_pelanggan') }}"
                   required>
            @error('nama_pelanggan')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Nama Petugas/Admin</label><br>
            <input type="text"
                   name="nama_petugas"
                   value="{{ old('nama_petugas') }}"
                   required>
            @error('nama_petugas')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Paket Laundry</label><br>
            <select name="paket" required>
                <option value="">-- Pilih Paket --</option>
                <option value="Reguler"
                    {{ old('paket') == 'Reguler' ? 'selected' : '' }}>
                    Reguler
                </option>
                <option value="Express"
                    {{ old('paket') == 'Express' ? 'selected' : '' }}>
                    Express
                </option>
            </select>
            @error('paket')
                <p style="color: red">{{ $message }}</p>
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
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Berat Cucian (kg)</label><br>
            <input type="number"
                   name="berat"
                   step="0.01"
                   min="0.1"
                   value="{{ old('berat') }}"
                   required>
            @error('berat')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Total Harga (Rp)</label><br>
            <input type="number"
                   name="total"
                   min="0"
                   value="{{ old('total') }}"
                   required>
            @error('total')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Status Pembayaran</label><br>
            <select name="status_pembayaran" required>
                <option value="Belum Dibayar"
                    {{ old('status_pembayaran', 'Belum Dibayar') == 'Belum Dibayar' ? 'selected' : '' }}>
                    Belum Dibayar
                </option>
                <option value="Lunas"
                    {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>
                    Lunas
                </option>
            </select>
            @error('status_pembayaran')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Status Cucian</label><br>
            <select name="status_cucian" required>
                <option value="Menunggu"
                    {{ old('status_cucian', 'Menunggu') == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="Diproses"
                    {{ old('status_cucian') == 'Diproses' ? 'selected' : '' }}>
                    Diproses
                </option>
                <option value="Selesai"
                    {{ old('status_cucian') == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
                <option value="Sudah Diambil"
                    {{ old('status_cucian') == 'Sudah Diambil' ? 'selected' : '' }}>
                    Sudah Diambil
                </option>
            </select>
            @error('status_cucian')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="4">{{ old('keterangan') }}</textarea>
            @error('keterangan')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        {{-- Upload Lampiran --}}
        <div>
            <label>Lampiran Foto / PDF</label><br>
            <input type="file"
                   name="lampiran"
                   accept=".jpg,.jpeg,.png,.pdf">

            <small>
                Format JPG, JPEG, PNG, atau PDF. Maksimal 5 MB.
            </small>

            @error('lampiran')
                <p style="color: red">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan Pesanan</button>
        <a href="{{ route('pesanan.index') }}">Batal</a>
    </form>
</div>
@endsection