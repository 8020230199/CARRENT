<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = \App\Models\Driver::all();
        return view('admin.drivers.index', compact('drivers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_driver' => 'required',
            'telepon' => 'required',
            'harga_harian' => 'required|numeric',
        ]);

        \App\Models\Driver::create([
            'nama_driver' => $request->nama_driver,
            'telepon' => $request->telepon,
            'harga_harian' => $request->harga_harian,
            'status' => 'tersedia',
        ]);

        return redirect()->back()->with('success', 'Supir berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        \App\Models\Driver::destroy($id);
        return redirect()->back()->with('success', 'Supir berhasil dihapus!');
    }
}
