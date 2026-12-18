
<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LaundryController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $pesanan = LaundryOrder::orderBy('id', 'desc')->get();

        return view('laundry.index', compact('pesanan'));
    }

    // Menampilkan form tambah pesanan
    public function create()
    {
        $this->authorize('create-orders');

        return view('laundry.create');
    }

    // Menyimpan pesanan baru
    public function store(Request $request)
    {
        $this->authorize('create-orders');

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_petugas' => 'required|string|max:255',
            'paket' => 'required|in:Reguler,Express',
            'berat' => 'required|numeric|min:0.1',
            'total' => 'required|integer|min:0',
            'status_pembayaran' => 'required|in:Belum Dibayar,Lunas',
            'status_cucian' => 'required|in:Menunggu,Diproses,Selesai,Sudah Diambil',
            'keterangan' => 'nullable|string',
        ]);

        $tanggalPembayaran = $validated['status_pembayaran'] === 'Lunas'
            ? now()
            : null;

        $estimasiSelesai = null;

        if ($validated['paket'] === 'Express' && $tanggalPembayaran) {
            $estimasiSelesai = $tanggalPembayaran->copy()->addHours(3);
        }

        LaundryOrder::create([
            'kode_transaksi' => 'LDY' . now()->format('YmdHis') . Str::upper(Str::random(4)),
            'tanggal_masuk' => now(),
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'nama_petugas' => $validated['nama_petugas'],
            'paket' => $validated['paket'],
            'berat' => $validated['berat'],
            'total' => $validated['total'],
            'status_pembayaran' => $validated['status_pembayaran'],
            'tanggal_pembayaran' => $tanggalPembayaran,
            'status_cucian' => $validated['status_cucian'],
            'estimasi_selesai' => $estimasiSelesai,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan laundry berhasil ditambahkan.');
    }

    // Menampilkan detail pesanan
    public function show($id)
    {
        $pesanan = LaundryOrder::findOrFail($id);

        return view('laundry.show', compact('pesanan'));
    }

    // Menampilkan form edit khusus Owner
    public function edit($id)
    {
        $this->authorize('manage-orders');

        $pesanan = LaundryOrder::findOrFail($id);

        return view('laundry.edit', compact('pesanan'));
    }

    // Memperbarui seluruh data pesanan khusus Owner
    public function update(Request $request, $id)
    {
        $this->authorize('manage-orders');

        $pesanan = LaundryOrder::findOrFail($id);

        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nama_petugas' => 'required|string|max:255',
            'paket' => 'required|in:Reguler,Express',
            'berat' => 'required|numeric|min:0.1',
            'total' => 'required|integer|min:0',
            'status_pembayaran' => 'required|in:Belum Dibayar,Lunas',
            'status_cucian' => 'required|in:Menunggu,Diproses,Selesai,Sudah Diambil',
            'keterangan' => 'nullable|string',
        ]);

        $tanggalPembayaran = null;

        if ($validated['status_pembayaran'] === 'Lunas') {
            $tanggalPembayaran = $pesanan->tanggal_pembayaran ?? now();
        }

        $estimasiSelesai = null;

        if ($validated['paket'] === 'Express' && $tanggalPembayaran) {
            $estimasiSelesai = $tanggalPembayaran->copy()->addHours(3);
        }

        $pesanan->update([
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'nama_petugas' => $validated['nama_petugas'],
            'paket' => $validated['paket'],
            'berat' => $validated['berat'],
            'total' => $validated['total'],
            'status_pembayaran' => $validated['status_pembayaran'],
            'tanggal_pembayaran' => $tanggalPembayaran,
            'status_cucian' => $validated['status_cucian'],
            'estimasi_selesai' => $estimasiSelesai,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan laundry berhasil diperbarui.');
    }

    // Memperbarui status cucian khusus Admin dan Owner
    public function updateStatus(Request $request, $id)
    {
        $this->authorize('update-order-status');

        $pesanan = LaundryOrder::findOrFail($id);

        $validated = $request->validate([
            'status_cucian' => 'required|in:Menunggu,Diproses,Selesai,Sudah Diambil',
        ]);

        // Hanya kolom status_cucian yang diperbarui
        $pesanan->update([
            'status_cucian' => $validated['status_cucian'],
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Status cucian berhasil diperbarui.');
    }

    // Menghapus pesanan khusus Owner
    public function destroy($id)
    {
        $this->authorize('manage-orders');

        $pesanan = LaundryOrder::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan laundry berhasil dihapus.');
    }
}
