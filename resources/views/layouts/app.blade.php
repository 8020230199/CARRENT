<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrent - Luxury Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #000;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.9) !important;
            backdrop-filter: blur(10px);
            padding: 15px 0;
            border-bottom: 1px solid #222;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 2px;
            color: #fff !important;
        }

        .nav-link {
            color: #aaa !important;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            margin-right: 15px;
            transition: 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #ffc107 !important;
        }

        .btn-login {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            border: 1px solid transparent;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #ffc107;
            color: #000;
        }

        .dropdown-menu-dark {
            background-color: #111;
            border: 1px solid #333;
        }

        .dropdown-item:hover {
            background-color: #ffc107;
            color: #000 !important;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">CAR<span class="text-warning">RENT</span></a>
            <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>

                    @php
                        // Logika Deteksi Login Hybrid
                        $isLoggedIn = Auth::check() || Session::has('user_login');
                        $userName = Auth::check() ? Auth::user()->name : Session::get('user_login');
                    @endphp

                    @if ($isLoggedIn)
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('client.bookings.index') ? 'active' : '' }}"
                                href="{{ route('client.bookings.index') }}">Riwayat Sewa</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="btn btn-warning ms-lg-3 dropdown-toggle fw-bold text-dark px-4 rounded-pill"
                                href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-2"></i> {{ $userName }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                                <li><a class="dropdown-item" href="{{ route('client.bookings.index') }}"><i
                                            class="fas fa-history me-2"></i> Pesanan Saya</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"><i
                                            class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="btn btn-login ms-lg-3 dropdown-toggle px-4 rounded-pill" href="#"
                                role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-sign-in-alt me-2"></i>LOGIN
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow border-warning">
                                <li><a class="dropdown-item py-2" href="{{ route('login.form', 'client') }}"><i
                                            class="fas fa-user me-2 text-warning"></i> Login Client</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ route('login.form', 'admin') }}"><i
                                            class="fas fa-user-shield me-2 text-danger"></i> Login Admin</a></li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div style="margin-top: 80px;">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<style>
    .booking-container {
        background-color: #121212;
        padding: 60px 0;
    }

    .card-booking {
        background-color: #1e1e1e;
        border-radius: 10px;
        overflow: hidden;
    }

    .car-info {
        background-color: #222;
        padding: 20px;
    }

    .form-control-luxury {
        background-color: #2a2a2a;
        color: #fff;
        border: 1px solid #444;
    }

    .form-control-luxury:focus {
        background-color: #2a2a2a;
        color: #fff;
        box-shadow: none;
