<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Driver;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil data supir (Status sesuai input Admin)
        $drivers = Driver::all();

        // Mengambil data mobil berdasarkan kategori (Status 'tersedia' untuk ditampilkan)
        $luxuryCars = Car::where('kategori', 'luxury')->where('status', 'tersedia')->get();
        $suvCars    = Car::where('kategori', 'suv')->where('status', 'tersedia')->get();
        $cityCars   = Car::where('kategori', 'city car')->where('status', 'tersedia')->get();
        $pickups    = Car::where('kategori', 'pick up')->where('status', 'tersedia')->get();

        // Mengirimkan semua variabel ke view welcome
        return view('welcome', compact(
            'drivers',
            'luxuryCars',
            'suvCars',
            'cityCars',
            'pickups'
        ));
    }
}
