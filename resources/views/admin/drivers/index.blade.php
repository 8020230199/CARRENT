<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Supir - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            <h4 class="fw-bold">CAR<span class="text-danger">RENT</span></h4>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link-admin"><i class="fas fa-th-large me-3"></i>
                Dashboard</a>
            <a href="{{ route('admin.cars.index') }}" class="nav-link-admin"><i class="fas fa-car me-3"></i> Kelola
                Mobil</a>
            <a href="{{ route('admin.drivers.index') }}" class="nav-link-admin active"><i
                    class="fas fa-user-tie me-3"></i> Kelola Supir</a>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link-admin"><i
                    class="fas fa-calendar-check me-3"></i> Booking</a>
            <a href="/" class="nav-link-admin mt-5 text-secondary border-top border-secondary pt-4"><i
                    class="fas fa-arrow-left me-3"></i> Kembali</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Manajemen Supir</h3>
            <button class="btn btn-danger px-4 py-2 rounded-pill fw-bold" data-bs-toggle="modal"
                data-bs-target="#modalTambah">
                <i class="fas fa-plus me-2"></i> Tambah Supir
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card-custom">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Supir</th>
                        <th>Telepon</th>
                        <th>Biaya Harian</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($drivers as $driver)
                        <tr>
                            <td>{{ $driver->id }}</td>
                            <td class="fw-bold">{{ $driver->nama_driver }}</td>
                            <td>{{ $driver->telepon }}</td>
                            <td class="text-danger fw-bold">Rp {{ number_format($driver->harga_harian, 0, ',', '.') }}
                            </td>
                            <td>
                                <span
                                    class="badge {{ $driver->status == 'tersedia' ? 'bg-success' : 'bg-warning' }} px-3">
                                    {{ ucfirst($driver->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.drivers.destroy', $driver->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus data supir ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                            class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Data supir kosong.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered text-dark">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header">
                    <h5 class="fw-bold">Tambah Supir Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.drivers.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Driver</label>
                            <input type="text" name="nama_driver" class="form-control" placeholder="Nama Lengkap"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" name="telepon" class="form-control" placeholder="Contoh: 0812..."
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga Harian (Rp)</label>
                            <input type="number" name="harga_harian" class="form-control" placeholder="Contoh: 200000"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger w-100 py-3 fw-bold rounded-pill">SIMPAN
                            SUPIR</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
