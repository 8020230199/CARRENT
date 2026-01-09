<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mobil - Admin</title>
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
            z-index: 1000;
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

        .nav-link-admin:hover {
            color: #ff4d4d;
            background: rgba(255, 77, 77, 0.05);
        }

        .nav-link-admin.active {
            color: #ff4d4d;
            background: rgba(255, 77, 77, 0.05);
            border-left: 3px solid #ff4d4d;
        }

        .modal-content {
            border-radius: 20px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="p-4">
            <h4 class="fw-bold tracking-tighter text-uppercase">Car<span class="text-danger">rent</span></h4>
        </div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-link-admin">
                <i class="fas fa-th-large me-3"></i> Dashboard
            </a>
            <a href="{{ route('admin.cars.index') }}" class="nav-link-admin active">
                <i class="fas fa-car me-3"></i> Kelola Mobil
            </a>
            <a href="{{ route('admin.drivers.index') }}" class="nav-link-admin">
                <i class="fas fa-user-tie me-3"></i> Kelola Supir
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link-admin"><i
                    class="fas fa-calendar-check me-3"></i> Booking</a>
            <a href="/" class="nav-link-admin mt-5 text-secondary border-top border-secondary pt-4">
                <i class="fas fa-arrow-left me-3"></i> Kembali
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Manajemen Kendaraan Mobil</h3>
            <button class="btn btn-danger px-4 py-2 rounded-pill fw-bold" data-bs-toggle="modal"
                data-bs-target="#modalTambah">
                <i class="fas fa-plus me-2"></i> Tambah Mobil Baru
            </button>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card-custom">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th class="text-secondary">Foto</th>
                        <th class="text-secondary">Nama Mobil</th>
                        <th class="text-secondary">Kategori</th>
                        <th class="text-secondary text-center">Harga/Hari</th>
                        <th class="text-secondary">Status</th>
                        <th class="text-secondary text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cars as $car)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $car->foto) }}" width="100"
                                    class="rounded shadow-sm">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $car->nama_mobil }}</div>
                                <small class="text-secondary">{{ $car->brand }} ({{ $car->plat_nomor }})</small>
                            </td>
                            <td>
                                <span class="badge border border-secondary text-uppercase"
                                    style="font-size: 0.7rem;">{{ $car->kategori }}</span>
                            </td>
                            <td class="text-danger fw-bold text-center">Rp
                                {{ number_format($car->harga_per_hari, 0, ',', '.') }}
                            </td>
                            <td>
                                <span
                                    class="badge {{ $car->status == 'tersedia' ? 'bg-success' : 'bg-warning text-dark' }} bg-opacity-75 px-3">
                                    {{ $car->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus mobil ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary italic">Belum ada kendaraan mobil
                                yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered text-dark">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light">
                    <h5 class="fw-bold mb-0">Tambah Kendaraan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Mobil</label>
                            <input type="text" name="nama_mobil" class="form-control"
                                placeholder="Contoh: Porsche 911" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Plat Nomor</label>
                                <input type="text" name="plat_nomor" class="form-control"
                                    placeholder="Contoh: BH 1234 ABC" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Merk (Brand)</label>
                                <input type="text" name="brand" class="form-control"
                                    placeholder="Contoh: Porsche" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori Kendaraan</label>
                            <select name="kategori" class="form-select" required>
                                <option value="" selected disabled>Pilih Kategori...</option>
                                <option value="luxury">Luxury Car</option>
                                <option value="suv">SUV Car</option>
                                <option value="city car">City Car</option>
                                <option value="pick up">Pick Up</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga Sewa / Hari (Rp)</label>
                            <input type="number" name="harga_per_hari" class="form-control"
                                placeholder="Contoh: 5000000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Mobil</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                            <small class="text-muted text-xs">*Gunakan format gambar berkualitas tinggi</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="submit" class="btn btn-danger w-100 py-3 fw-bold rounded-pill shadow">
                            SIMPAN MOBIL KE DATABASE
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
