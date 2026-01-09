<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    // Tampilkan daftar mobil
    public function index()
    {
        $cars = Car::all();
        return view('admin.cars.index', compact('cars'));
    }

    // Simpan mobil baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_mobil' => 'required',
            'plat_nomor' => 'required|unique:cars',
            'brand' => 'required',
            'harga_per_hari' => 'required|numeric',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        // Upload Foto
        $fotoPath = $request->file('foto')->store('cars', 'public');

        Car::create([
            'nama_mobil' => $request->nama_mobil,
            'plat_nomor' => $request->plat_nomor,
            'brand' => $request->brand,
            'harga_per_hari' => $request->harga_per_hari,
            'foto' => $fotoPath,
            'status' => 'Tersedia',
        ]);

        return redirect()->back()->with('success', 'Mobil berhasil ditambahkan!');
    }

    // Hapus Mobil
    public function destroy($id)
    {
        $car = Car::findOrFail($id);
        Storage::disk('public')->delete($car->foto);
        $car->delete();
        return redirect()->back()->with('success', 'Mobil berhasil dihapus!');
    }
}
