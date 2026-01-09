<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_booking',
        'nama_customer',
        'nik',
        'car_id',
        'driver_id',
        'tgl_mulai',
        'tgl_selesai',
        'total_harga',
        'status_pembayaran',
        'status_booking'
    ];

    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}
