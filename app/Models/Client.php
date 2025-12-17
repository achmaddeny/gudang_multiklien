<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'perusahaan',
        'kontak',
        'email'
    ];

    // RELASI KE BARANG
    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class);
    }
}
