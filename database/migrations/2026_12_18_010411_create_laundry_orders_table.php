<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('laundry_orders', function (Blueprint $table) {
        $table->id();
        $table->string('kode_transaksi')->unique();
        $table->dateTime('tanggal_masuk');
        $table->string('nama_pelanggan');
        $table->string('nama_petugas');
        $table->string('paket');
        $table->decimal('berat', 8, 2);
        $table->unsignedBigInteger('total');
        $table->string('status_pembayaran')->default('Belum Dibayar');
        $table->dateTime('tanggal_pembayaran')->nullable();
        $table->string('status_cucian')->default('Menunggu');
        $table->dateTime('estimasi_selesai')->nullable();
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('laundry_orders');
}
};
