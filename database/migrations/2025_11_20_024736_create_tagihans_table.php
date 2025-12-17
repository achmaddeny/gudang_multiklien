<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tagihan')->unique();
            $table->date('tanggal');
            $table->unsignedBigInteger('barang_keluar_id');
            $table->integer('jumlah');
            $table->integer('harga_satuan');
            $table->integer('total_harga');
            $table->string('status')->default('belum bayar');
            $table->timestamps();

            $table->foreign('barang_keluar_id')->references('id')->on('barang_keluars')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
