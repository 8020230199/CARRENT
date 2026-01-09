<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Driver;
use App\Models\Booking;
use App\Models\User; // Pastikan model User diimport jika ada

class AdminController extends Controller
{
    public function index()
    {
        // Statistik untuk Stat-Cards
        $totalMobil = Car::count();
        $totalBookingAktif = Booking::where('status_booking', 'aktif')->count();
        $totalPendapatan = Booking::where('status_booking', 'selesai')->sum('total_harga');

        // Asumsi 'client' adalah User dengan role tertentu, atau count total user
        $totalUser = User::count();

        // Aktivitas Terbaru (Eager Loading car & driver, tanpa user)
        $recentBookings = Booking::with(['car', 'driver'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMobil',
            'totalBookingAktif',
            'totalPendapatan',
            'totalUser',
            'recentBookings'
        ));
    }
}
