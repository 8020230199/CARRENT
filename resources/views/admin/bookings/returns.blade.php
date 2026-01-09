<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Proses Pengembalian - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0a0a0a;
            color: white;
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

        .card-custom {
            background: #151515;
            border: 1px solid #222;
            border-radius: 15px;
            padding: 20px;
        }

        .nav-link-admin {
            color: #888;
            padding: 15px 25px;
            display: block;
            text-decoration: none;
        }

        .nav-link-admin.active {
            color: #ff4d4d;
            background: rgba(255, 77, 77, 0.05);
            border-left: 3px solid #ff4d4d;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="p-4">
            <h4 class="fw-bold text-uppercase">Car<span class="text-danger">rent</span></h4>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link-admin"><i class="fas fa-th-large me-3"></i>
                Dashboard</a>
            <a href="{{ route('admin.cars.index') }}" class="nav-link-admin"><i class="fas fa-car me-3"></i> Kelola
                Mobil</a>
            <a href="{{ route('admin.drivers.index') }}" class="nav-link-admin"><i class="fas fa-user-tie me-3"></i>
                Kelola Supir</a>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link-admin"><i
                    class="fas fa-calendar-check me-3"></i> Booking</a>
            <a href="{{ route('admin.returns.index') }}" class="nav-link-admin active"><i class="fas fa-undo me-3"></i>
                Pengembalian</a>
        </nav>
    </div>

    <div class="main-content">
        <h3 class="mb-4">Mobil Yang Harus Kembali</h3>

        @if (session('success'))
            <div class="alert alert-success border-0">{{ session('success') }}</div>
        @endif

        <div class="card-custom">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Mobil</th>
                        <th>Tgl Selesai</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td><span class="text-danger fw-bold">{{ $booking->kode_booking }}</span></td>
                            <td>{{ $booking->nama_customer }}</td>
                            <td>{{ $booking->car->nama_mobil ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->tgl_selesai)->format('d M Y') }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.bookings.complete', $booking->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm px-4">
                                        <i class="fas fa-check-circle me-1"></i> Proses Kembali
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">Semua mobil sudah dikembalikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
