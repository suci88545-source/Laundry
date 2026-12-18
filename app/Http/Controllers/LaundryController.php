<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;

class LaundryController extends Controller
{
    // Menampilkan semua pesanan laundry
    public function index()
    {
        $pesanan = LaundryOrder::all();

        return view('laundry.index', compact('pesanan'));
    }

    // Menampilkan detail pesanan berdasarkan ID
    public function show($id)
    {
        $pesanan = LaundryOrder::findOrFail($id);

        return view('laundry.show', compact('pesanan'));
    }
}
