<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixBarangsTable extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {

            if (!Schema::hasColumn('barangs', 'client_id')) {
                $table->foreignId('client_id')->nullable()->after('id');
            }

            if (!Schema::hasColumn('barangs', 'stok')) {
                $table->integer('stok')->default(0)->after('kode');
            }

            if (!Schema::hasColumn('barangs', 'lokasi')) {
                $table->string('lokasi')->nullable()->after('stok');
            }

            if (!Schema::hasColumn('barangs', 'tanggal_masuk')) {
                $table->date('tanggal_masuk')->nullable()->after('lokasi');
            }

            if (!Schema::hasColumn('barangs', 'harga')) {
                $table->integer('harga')->default(0)->after('tanggal_masuk');
            }
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            //
        });
    }
}
