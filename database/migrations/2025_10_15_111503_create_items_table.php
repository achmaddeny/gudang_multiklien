<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel items.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel clients
            $table->foreignId('client_id')
                  ->constrained('clients')
                  ->onDelete('cascade');
            
            // Kolom data barang
            $table->string('nama_barang');
            $table->string('kode_barang')->unique();
            $table->integer('stok')->default(0);
            $table->string('lokasi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
