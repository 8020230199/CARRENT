@extends('layouts.app')

@section('content')
    <style>
        .hero-section {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-title {
            font-size: calc(4rem + 4vw);
            font-weight: 900;
            letter-spacing: -5px;
            color: #fff;
            line-height: 1;
        }

        .hero-subtitle {
            color: #ffc107;
            letter-spacing: 8px;
            text-transform: uppercase;
            font-size: 1rem;
            margin-top: 10px;
        }

        .section-padding {
            padding: 100px 0;
            background-color: #000;
            color: #fff;
        }

        .nav-tabs-custom {
            border: none;
            justify-content: center;
            margin-bottom: 50px;
        }

        .nav-tabs-custom .nav-link {
            color: #666;
            border: none;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 15px 30px;
            transition: 0.3s;
        }

        .nav-tabs-custom .nav-link.active {
            color: #ffc107 !important;
            background: transparent;
            border-bottom: 2px solid #ffc107;
        }

        .card-luxury {
            background: #111;
            border: 1px solid #222;
            border-radius: 0;
            transition: 0.4s;
            margin-bottom: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card-luxury:hover {
            border-color: #ffc107;
            transform: translateY(-10px);
        }

        .car-img-container {
            width: 100%;
            height: 230px;
            overflow: hidden;
            background: #050505;
        }

        .car-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .card-luxury:hover .car-img-container img {
            transform: scale(1.1);
        }

        .driver-avatar {
            width: 100px;
            height: 100px;
            background: #1a1a1a;
            border: 2px solid #ffc107;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #ffc107;
        }

        .contact-btn {
            background: #ffc107;
            color: #000;
            font-weight: bold;
            text-decoration: none;
            padding: 15px;
            display: block;
            margin-top: auto;
            text-align: center;
            transition: 0.3s;
            border: none;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .contact-btn:hover {
            background: #fff;
            color: #000;
        }

        .btn-disabled {
            background: #333;
            color: #777;
            cursor: not-allowed;
        }
    </style>

    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title text-uppercase">Carrent</h1>
            <p class="hero-subtitle">Premium Car Rental Experience</p>
            <div class="mt-5">
                <a href="#layanan" class="btn btn-outline-light px-5 py-3 rounded-0 tracking-widest text-uppercase">LIHAT
                    KOLEKSI</a>
            </div>
        </div>
    </section>

    <section id="layanan" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-uppercase">Layanan Kendaraan & Supir</h2>
                <div style="width: 50px; height: 3px; background: #ffc107; margin: 20px auto;"></div>
            </div>

            <ul class="nav nav-tabs nav-tabs-custom" id="layananTab" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab"
                        data-bs-target="#luxury-tab">Luxury</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#suv-tab">SUV</button>
                </li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#city-tab">City
                        Car</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#pickup-tab">Pick
                        Up</button></li>
                <li class="nav-item"><button class="nav-link text-warning" data-bs-toggle="tab"
                        data-bs-target="#supir-tab"><i class="fas fa-user-tie me-2"></i>Daftar Supir</button></li>
            </ul>

            <div class="tab-content pt-4">
                @php
                    $isLoggedIn = Auth::check() || Session::has('user_login');
                    $categories = [
                        'luxury-tab' => $luxuryCars,
                        'suv-tab' => $suvCars,
                        'city-tab' => $cityCars,
                        'pickup-tab' => $pickups,
                    ];
                @endphp

                @foreach ($categories as $id => $cars)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $id }}">
                        <div class="row g-4">
                            @forelse($cars as $car)
                                <div class="col-md-4">
                                    <div class="card card-luxury text-white">
                                        <div class="car-img-container">
                                            <img src="{{ $car->foto ? asset('storage/' . $car->foto) : 'https://via.placeholder.com/600x400?text=Mobil+Premium' }}"
                                                alt="{{ $car->nama_mobil }}">
                                        </div>

                                        <div class="p-4 text-center d-flex flex-column flex-grow-1">
                                            <h5 class="fw-bold text-uppercase mb-1">{{ $car->nama_mobil }}</h5>
                                            <p class="text-secondary small mb-3">{{ $car->brand }}</p>
                                            <h4 class="text-warning fw-bold mb-4">
                                                Rp {{ number_format($car->harga_per_hari, 0, ',', '.') }}
                                                <span class="fs-6 text-white fw-normal">/ hari</span>
                                            </h4>

                                            {{-- DETEKSI LOGIN HYBRID: Supaya tidak looping ke login lagi --}}
                                            @if ($isLoggedIn)
                                                <a href="{{ route('client.booking.create', $car->id) }}"
                                                    class="contact-btn">BOOKING SEKARANG</a>
                                            @else
                                                <a href="{{ route('login.form', 'client') }}" class="contact-btn"
                                                    style="background: #666; color: #fff;">SEWA SEKARANG</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center text-secondary py-5">
                                    <p>Mobil kategori ini sedang tidak tersedia.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach

                <div class="tab-pane fade" id="supir-tab">
                    <div class="row g-4 justify-content-center">
                        @forelse($drivers as $driver)
                            <div class="col-md-3">
                                <div class="card card-luxury p-4 text-center text-white">
                                    <div class="driver-avatar"><i class="fas fa-user-tie fa-3x"></i></div>
                                    <h5 class="fw-bold text-uppercase mb-1">{{ $driver->nama_driver }}</h5>
                                    <p class="text-warning mb-3">Rp {{ number_format($driver->harga_harian, 0, ',', '.') }}
                                        / hari</p>

                                    @if ($driver->status == 'tersedia')
                                        <span class="badge bg-success mb-3 py-2 rounded-0">TERSEDIA</span>
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $driver->telepon) }}"
                                            class="contact-btn">HUBUNGI SUPIR</a>
                                    @else
                                        <span class="badge bg-danger mb-3 py-2 rounded-0">SIBUK</span>
                                        <button class="contact-btn btn-disabled" disabled>TIDAK TERSEDIA</button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-secondary py-5">
                                <p>Belum ada data supir.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
