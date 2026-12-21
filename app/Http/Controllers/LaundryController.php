<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LaundryOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaundryController extends Controller
{
    // Menampilkan daftar pesanan, pencarian, filter kategori, dan pagination
    public function index(Request $request)
    {
        $query = LaundryOrder::with('category');

        // Fitur pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_transaksi', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('nama_petugas', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Pagination 5 data per halaman
        $pesanan = $query->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();

        return view('laundry.index', compact('pesanan', 'categories'));
    }

    // Menampilkan form tambah pesanan
    public function create()
    {
        Gate::authorize('create-orders');

        $categories = Category::orderBy('nama')->get();

        return view('laundry.create', compact('categories'));
    }

    // Menyimpan pesanan baru
    public function store(Request $request)
    {
        Gate::authorize('create-orders');

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_petugas' => 'required|string|max:255',
            'paket' => 'required|in:Reguler,Express',
            'category_id' => 'nullable|exists:categories,id',
            'berat' => 'required|numeric|min:0.1',
            'total' => 'required|integer|min:0',
            'status_pembayaran' => 'required|in:Belum Dibayar,Lunas',
            'status_cucian' => 'required|in:Menunggu,Diproses,Selesai,Sudah Diambil',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $tanggalPembayaran = $validated['status_pembayaran'] === 'Lunas'
            ? now()
            : null;

        $estimasiSelesai = null;

        if ($validated['paket'] === 'Express' && $tanggalPembayaran) {
            $estimasiSelesai = $tanggalPembayaran->copy()->addHours(3);
        }

        // Upload lampiran jika ada
        $lampiran = null;

        if ($request->hasFile('lampiran')) {
            $lampiran = $request->file('lampiran')
                ->store('lampiran', 'public');
        }

        LaundryOrder::create([
            'kode_transaksi' => 'LDY' . now()->format('YmdHis') . Str::upper(Str::random(4)),
            'tanggal_masuk' => now(),
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'nama_petugas' => $validated['nama_petugas'],
            'paket' => $validated['paket'],
            'category_id' => $validated['category_id'] ?? null,
            'berat' => $validated['berat'],
            'total' => $validated['total'],
            'status_pembayaran' => $validated['status_pembayaran'],
            'tanggal_pembayaran' => $tanggalPembayaran,
            'status_cucian' => $validated['status_cucian'],
            'estimasi_selesai' => $estimasiSelesai,
            'keterangan' => $validated['keterangan'] ?? null,
            'lampiran' => $lampiran,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan laundry berhasil ditambahkan.');
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = LaundryOrder::with('category')->findOrFail($id);

        return view('laundry.show', compact('pesanan'));
    }

    // Menampilkan form edit khusus Owner
    public function edit($id)
    {
        Gate::authorize('manage-orders');

        $pesanan = LaundryOrder::findOrFail($id);
        $categories = Category::orderBy('nama')->get();

        return view('laundry.edit', compact('pesanan', 'categories'));
    }

    // Memperbarui seluruh data pesanan khusus Owner
    public function update(Request $request, $id)
    {
        Gate::authorize('manage-orders');

        $pesanan = LaundryOrder::findOrFail($id);

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_petugas' => 'required|string|max:255',
            'paket' => 'required|in:Reguler,Express',
            'category_id' => 'nullable|exists:categories,id',
            'berat' => 'required|numeric|min:0.1',
            'total' => 'required|integer|min:0',
            'status_pembayaran' => 'required|in:Belum Dibayar,Lunas',
            'status_cucian' => 'required|in:Menunggu,Diproses,Selesai,Sudah Diambil',
            'keterangan' => 'nullable|string',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $tanggalPembayaran = null;

        if ($validated['status_pembayaran'] === 'Lunas') {
            $tanggalPembayaran = $pesanan->tanggal_pembayaran ?? now();
        }

        $estimasiSelesai = null;

        if ($validated['paket'] === 'Express' && $tanggalPembayaran) {
            $estimasiSelesai = $tanggalPembayaran->copy()->addHours(3);
        }

        // Pertahankan lampiran lama jika tidak mengunggah file baru
        $lampiran = $pesanan->lampiran;

        if ($request->hasFile('lampiran')) {
            if ($lampiran) {
                Storage::disk('public')->delete($lampiran);
            }

            $lampiran = $request->file('lampiran')
                ->store('lampiran', 'public');
        }

        $pesanan->update([
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'nama_petugas' => $validated['nama_petugas'],
            'paket' => $validated['paket'],
            'category_id' => $validated['category_id'] ?? null,
            'berat' => $validated['berat'],
            'total' => $validated['total'],
            'status_pembayaran' => $validated['status_pembayaran'],
            'tanggal_pembayaran' => $tanggalPembayaran,
            'status_cucian' => $validated['status_cucian'],
            'estimasi_selesai' => $estimasiSelesai,
            'keterangan' => $validated['keterangan'] ?? null,
            'lampiran' => $lampiran,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan laundry berhasil diperbarui.');
    }

    // Memperbarui status cucian khusus Admin dan Owner
    public function updateStatus(Request $request, $id)
    {
        Gate::authorize('update-order-status');

        $pesanan = LaundryOrder::findOrFail($id);

        $validated = $request->validate([
            'status_cucian' => 'required|in:Menunggu,Diproses,Selesai,Sudah Diambil',
        ]);

        $pesanan->update([
            'status_cucian' => $validated['status_cucian'],
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Status cucian berhasil diperbarui.');
    }

    // Menghapus pesanan khusus Owner
    public function destroy($id)
    {
        Gate::authorize('manage-orders');

        $pesanan = LaundryOrder::findOrFail($id);

        // Hapus file lampiran dari storage jika tersedia
        if ($pesanan->lampiran) {
            Storage::disk('public')->delete($pesanan->lampiran);
        }

        $pesanan->delete();

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan laundry berhasil dihapus.');
    }
}
