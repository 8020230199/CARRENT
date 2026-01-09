<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Booking Management | Admin Panel</title>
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
            transition: 0.3s;
        }

        .nav-link-admin:hover,
        .nav-link-admin.active {
            color: #ff4d4d;
            background: rgba(255, 77, 77, 0.05);
            border-left: 3px solid #ff4d4d;
        }

        .table {
            color: #eee;
        }

        .modal-content {
            background: #1a1a1a;
            color: white;
            border: 1px solid #333;
        }

        .form-control,
        .form-select {
            background: #222;
            border: 1px solid #444;
            color: white;
        }

        .form-control:focus,
        .form-select:focus {
            background: #252525;
            color: white;
            border-color: #ff4d4d;
            box-shadow: none;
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
            <a href="{{ route('admin.bookings.index') }}" class="nav-link-admin active"><i
                    class="fas fa-calendar-check me-3"></i> Booking</a>
            <a href="{{ route('admin.returns.index') }}" class="nav-link-admin"><i class="fas fa-undo me-3"></i>
                Pengembalian</a>
            <a href="/" class="nav-link-admin mt-5 text-secondary border-top border-secondary pt-4"><i
                    class="fas fa-arrow-left me-3"></i> Kembali</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Daftar Transaksi</h3>
            <button class="btn btn-danger px-4 py-2 rounded-pill fw-bold" data-bs-toggle="modal"
                data-bs-target="#modalBooking">
                <i class="fas fa-plus me-2"></i> Buat Pesanan Baru
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 mb-4 bg-success text-white">{{ session('success') }}</div>
        @endif

        <div class="card-custom">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Customer</th>
                            <th>Mobil</th>
                            <th>Supir</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td><span class="text-danger fw-bold">{{ $booking->kode_booking }}</span></td>
                                <td>{{ $booking->nama_customer }}</td>
                                <td>{{ $booking->car->nama_mobil ?? 'Unit Dihapus' }}</td>
                                <td>{{ $booking->driver->nama_driver ?? 'Lepas Kunci' }}</td>
                                <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span
                                        class="badge {{ $booking->status_booking == 'aktif' ? 'bg-primary' : 'bg-success' }}">
                                        {{ $booking->status_booking == 'aktif' ? 'Sedang Disewa' : 'Selesai' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        @if ($booking->status_booking == 'aktif')
                                            <form action="{{ route('admin.bookings.complete', $booking->id) }}"
                                                method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Konfirmasi pengembalian?')">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.bookings.destroy', $booking->id) }}"
                                            method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Hapus transaksi?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-secondary">Belum ada transaksi saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalBooking" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.bookings.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-secondary">
                        <h5 class="fw-bold"><i class="fas fa-file-invoice me-2 text-danger"></i>Form Sewa Mobil Baru
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Pelanggan</label>
                                <input type="text" name="nama_customer" class="form-control" placeholder="Input Nama"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK KTP</label>
                                <input type="text" name="nik" class="form-control" placeholder="16 Digit NIK"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pilih Mobil</label>
                                <select name="car_id" class="form-select" required>
                                    <option value="" selected disabled>Pilih Unit Tersedia</option>
                                    @foreach ($cars as $car)
                                        <option value="{{ $car->id }}">{{ $car->nama_mobil }} (Rp
                                            {{ number_format($car->harga_per_hari) }}/hari)</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Opsi Supir</label>
                                <select name="driver_id" class="form-select">
                                    <option value="">Tanpa Supir (Lepas Kunci)</option>
                                    @foreach ($drivers as $driver)
                                        <option value="{{ $driver->id }}">{{ $driver->nama_driver }} (+Rp
                                            {{ number_format($driver->harga_harian) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tgl_mulai" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tgl_selesai" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger px-5 fw-bold">PROSES BOOKING</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
