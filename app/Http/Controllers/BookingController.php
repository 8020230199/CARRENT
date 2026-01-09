<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class BookingController extends Controller
{
    private function checkClientLogin()
    {
        if (!Session::has('user_login') && !Auth::check()) {
            Session::put('url.intended', url()->current());
            return false;
        }
        return true;
    }

    // --- ADMIN FEATURES ---
    public function index()
    {
        // OPTIMASI: Eager loading 'car' dan 'driver' untuk menghindari N+1 Query
        $bookings = Booking::with(['car', 'driver'])->latest()->get();

        // PERBAIKAN: Ambil data mobil dan supir yang tersedia untuk Form Modal Admin
        $cars = Car::where('status', 'tersedia')->get();
        $drivers = Driver::where('status', 'tersedia')->get();

        return view('admin.bookings.index', compact('bookings', 'cars', 'drivers'));
    }

    public function returns()
    {
        $bookings = Booking::with(['car', 'driver'])->where('status_booking', 'aktif')->latest()->get();
        return view('admin.bookings.returns', compact('bookings'));
    }

    // Tambahkan fungsi store untuk Admin (tadi tidak ada di snippet Anda)
    public function store(Request $request)
    {
        $request->validate([
            'nama_customer' => 'required',
            'nik' => 'required',
            'car_id' => 'required|exists:cars,id',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
        ]);

        return $this->processBooking($request, $request->nama_customer, $request->nik, 'admin');
    }

    public function complete($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status_booking' => 'selesai', 'status_pembayaran' => 'lunas']);

        // Set mobil dan supir kembali tersedia
        Car::where('id', $booking->car_id)->update(['status' => 'tersedia']);
        if ($booking->driver_id) {
            Driver::where('id', $booking->driver_id)->update(['status' => 'tersedia']);
        }
        return redirect()->back()->with('success', 'Unit kembali tersedia.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Jika dihapus saat masih aktif, kembalikan status unit
        if ($booking->status_booking == 'aktif') {
            Car::where('id', $booking->car_id)->update(['status' => 'tersedia']);
            if ($booking->driver_id) {
                Driver::where('id', $booking->driver_id)->update(['status' => 'tersedia']);
            }
        }
        $booking->delete();
        return redirect()->back()->with('success', 'Transaksi berhasil dihapus.');
    }

    // --- CLIENT FEATURES ---
    public function clientIndex()
    {
        if (!$this->checkClientLogin()) return redirect()->route('login.form', 'client');

        $customerName = Auth::check() ? Auth::user()->name : Session::get('user_login');
        $bookings = Booking::with(['car', 'driver'])->where('nama_customer', $customerName)->latest()->get();
        return view('client.bookings.index', compact('bookings'));
    }

    public function clientCreate($car_id)
    {
        if (!$this->checkClientLogin()) return redirect()->route('login.form', 'client');

        $car = Car::where('id', $car_id)->where('status', 'tersedia')->firstOrFail();
        $drivers = Driver::where('status', 'tersedia')->get();
        return view('client.bookings.create', compact('car', 'drivers'));
    }

    public function clientStore(Request $request)
    {
        if (!$this->checkClientLogin()) return redirect()->route('login.form', 'client');

        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'tgl_mulai' => 'required|date|after_or_equal:today',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
        ]);

        $nama = Auth::check() ? Auth::user()->name : Session::get('user_login');
        $nik = Auth::check() ? (Auth::user()->nik ?? 'ADMIN-MANUAL') : 'USER-CLIENT';

        return $this->processBooking($request, $nama, $nik, 'client');
    }

    // --- CORE ENGINE ---
    private function processBooking($request, $nama, $nik, $role)
    {
        $car = Car::findOrFail($request->car_id);

        $driverHarga = 0;
        if ($request->driver_id) {
            $driver = Driver::findOrFail($request->driver_id);
            $driverHarga = $driver->harga_harian;
            $driver->update(['status' => 'disewa']);
        }

        $durasi = (new \DateTime($request->tgl_mulai))->diff(new \DateTime($request->tgl_selesai))->days + 1;
        $total = ($car->harga_per_hari + $driverHarga) * $durasi;

        Booking::create([
            'kode_booking' => ($role == 'admin' ? 'TRX-' : 'BK-') . strtoupper(uniqid()),
            'nama_customer' => $nama,
            'nik' => $nik,
            'car_id' => $request->car_id,
            'driver_id' => $request->driver_id,
            'tgl_mulai' => $request->tgl_mulai,
            'tgl_selesai' => $request->tgl_selesai,
            'total_harga' => $total,
            'status_booking' => 'aktif',
            'status_pembayaran' => 'pending'
        ]);

        $car->update(['status' => 'disewa']);
        $route = ($role == 'client') ? 'client.bookings.index' : 'admin.bookings.index';
        return redirect()->route($route)->with('success', 'Booking Berhasil diproses!');
    }
}
