<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    // Daftarkan kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama_mobil',
        'brand',
        'plat_nomor',
        'harga_per_hari',
        'foto',
        'status'
    ];
}
