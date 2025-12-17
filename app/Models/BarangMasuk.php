<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'client_id',
        'jumlah',
        'tanggal_masuk',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
    public function client()
{
    return $this->belongsTo(Client::class);
}
}
