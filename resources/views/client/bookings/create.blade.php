@extends('layouts.app')

@section('content')
    <style>
        .booking-container {
            padding: 120px 0;
            background: #000;
            min-height: 100vh;
        }

        .card-booking {
            background: #111;
            border: 1px solid #333;
            border-radius: 15px;
            overflow: hidden;
        }

        .car-info {
            background: #1a1a1a;
            padding: 20px;
            border-bottom: 1px solid #333;
        }

        .form-label {
            color: #aaa;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Container Input dengan Ikon Kustom */
        .input-custom-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-custom-group i {
            position: absolute;
            right: 15px;
            color: #ffc107;
            /* Warna emas agar sangat kontras */
            pointer-events: none;
            font-size: 1.1rem;
        }

        .form-control-luxury {
            background: #050505;
            border: 1px solid #333;
            color: #fff;
            padding: 12px;
            padding-right: 40px;
            /* Ruang untuk ikon */
            border-radius: 5px;
            width: 100%;
            color-scheme: dark;
            /* Memastikan kalender pop-up tetap gelap */
        }

        /* SEMBUNYIKAN IKON BAWAAN BROWSER TOTAL */
        .form-control-luxury::-webkit-calendar-picker-indicator {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            cursor: pointer;
            opacity: 0;
            /* Kita buat transparan tapi tetap bisa diklik */
        }

        .form-control-luxury:focus {
            background: #0a0a0a;
            border-color: #ffc107;
            color: #fff;
            box-shadow: none;
        }

        .form-control-luxury[readonly] {
            background: #111;
            color: #666;
            border-color: #222;
        }

        .btn-book {
            background: #ffc107;
            color: #000;
            font-weight: 700;
            padding: 15px;
            border: none;
            border-radius: 5px;
            transition: 0.3s;
            width: 100%;
            text-transform: uppercase;
        }

        .btn-book:hover {
            background: #fff;
            transform: translateY(-2px);
        }
    </style>

    <div class="booking-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @if ($errors->any())
                        <div class="alert alert-danger bg-dark text-danger border-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card-booking shadow-lg">
                        <div class="car-info d-flex align-items-center">
                            @if ($car->foto)
                                <img src="{{ asset('storage/' . $car->foto) }}" width="150" class="rounded me-4 shadow">
                            @else
                                <img src="https://via.placeholder.com/150x100?text=No+Image" width="150"
                                    class="rounded me-4 shadow">
                            @endif
                            <div>
                                <h3 class="fw-bold mb-1 text-white">{{ $car->nama_mobil }}</h3>
                                <p class="text-secondary mb-2">{{ $car->brand }} • {{ $car->tahun }}</p>
                                <p class="text-warning fw-bold mb-0">Rp
                                    {{ number_format($car->harga_per_hari, 0, ',', '.') }} <span
                                        class="text-white small fw-normal">/ Hari</span></p>
                            </div>
                        </div>

                        <div class="p-4 p-md-5">
                            <form action="{{ route('client.booking.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="car_id" value="{{ $car->id }}">

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Penyewa</label>
                                        <input type="text" class="form-control form-control-luxury"
                                            value="{{ Auth::check() ? Auth::user()->name : Session::get('user_login') }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor NIK</label>
                                        <input type="text" class="form-control form-control-luxury"
                                            value="{{ Auth::check() ? Auth::user()->nik ?? 'Lengkapi di Profil' : 'NIK-SIMULASI' }}"
                                            readonly>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label">Pilih Supir</label>
                                        <select name="driver_id" class="form-select form-control-luxury">
                                            <option value="">Lepas Kunci (Tanpa Supir)</option>
                                            @php $drivers = \App\Models\Driver::where('status', 'tersedia')->get(); @endphp
                                            @foreach ($drivers as $driver)
                                                <option value="{{ $driver->id }}">{{ $driver->nama_driver }} (+ Rp
                                                    {{ number_format($driver->harga_harian, 0, ',', '.') }}/hari)</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Tanggal Mulai</label>
                                        <div class="input-custom-group">
                                            <input type="date" name="tgl_mulai" class="form-control form-control-luxury"
                                                required min="{{ date('Y-m-d') }}">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Tanggal Selesai</label>
                                        <div class="input-custom-group">
                                            <input type="date" name="tgl_selesai"
                                                class="form-control form-control-luxury" required
                                                min="{{ date('Y-m-d') }}">
                                            <i class="fas fa-calendar-alt"></i>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-5">
                                        <div class="p-3 bg-dark rounded border border-secondary mb-4">
                                            <small class="text-secondary d-block mb-1">Catatan Penting:</small>
                                            <ul class="small text-secondary mb-0">
                                                <li>Pastikan tanggal sewa sudah benar.</li>
                                                <li>Mobil otomatis terkunci (disewa) setelah booking berhasil.</li>
                                            </ul>
                                        </div>
                                        <button type="submit" class="btn-book">Konfirmasi Penyewaan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
