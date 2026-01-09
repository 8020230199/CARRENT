<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Carrent Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --admin-red: #ff4d4d;
            --dark-bg: #0a0a0a;
            --card-bg: #151515;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'Inter', sans-serif;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: #000;
            position: fixed;
            border-right: 1px solid #222;
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        .nav-link-admin {
            color: #888;
            padding: 15px 25px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-link-admin:hover,
        .nav-link-admin.active {
            color: var(--admin-red);
            background: rgba(255, 77, 77, 0.05);
            border-left: 3px solid var(--admin-red);
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid #222;
            border-radius: 15px;
            padding: 25px;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="p-4 mb-4">
            <h4 class="fw-bold">CAR<span style="color: var(--admin-red)">RENT</span></h4>
            <span class="badge bg-danger p-1 px-2" style="font-size: 0.6rem;">ADMIN PANEL</span>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link-admin active"><i class="fas fa-th-large me-3"></i>
                Dashboard</a>
            <a href="{{ route('admin.cars.index') }}" class="nav-link-admin"><i class="fas fa-car me-3"></i> Kelola
                Mobil</a>
            <a href="{{ route('admin.drivers.index') }}" class="nav-link-admin"><i class="fas fa-user-tie me-3"></i>
                Kelola Supir</a>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link-admin"><i
                    class="fas fa-calendar-check me-3"></i> Booking</a>
            <a href="{{ route('admin.returns.index') }}" class="nav-link-admin"><i class="fas fa-undo me-3"></i>
                Pengembalian</a>
            <a href="/" class="nav-link-admin mt-5 text-secondary border-top border-secondary pt-4">
                <i class="fas fa-arrow-left me-3"></i> Kembali
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <h5 class="text-secondary small">Total Mobil</h5>
                    <h3 class="fw-bold">{{ $totalMobil }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h5 class="text-secondary small">Booking Aktif</h5>
                    <h3 class="fw-bold">{{ $totalBookingAktif }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <h5 class="text-secondary small">Total Pendapatan</h5>
                    <h3 class="fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="card-custom p-4" style="background: var(--card-bg); border-radius: 15px; border: 1px solid #222;">
            <h5 class="fw-bold mb-4">Aktivitas Booking Terbaru</h5>
            <table class="table table-dark">
                <thead>
                    <tr class="text-secondary small">
                        <th>KODE</th>
                        <th>CUSTOMER</th>
                        <th>MOBIL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentBookings as $booking)
                        <tr>
                            <td class="text-danger fw-bold">{{ $booking->kode_booking }}</td>
                            <td>{{ $booking->nama_customer }}</td>
                            <td>{{ $booking->car->nama_mobil ?? 'N/A' }}</td>
                            <td>
                                <span
                                    class="badge {{ $booking->status_booking == 'aktif' ? 'bg-primary' : 'bg-success' }}">
                                    {{ strtoupper($booking->status_booking) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
