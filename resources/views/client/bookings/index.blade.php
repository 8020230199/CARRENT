@extends('layouts.app')

@section('content')
    <style>
        .history-wrapper {
            padding: 120px 0;
            background-color: #000;
            min-height: 100vh;
            color: #fff;
        }

        .status-badge {
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        .bg-pending {
            background: #ffc107;
            color: #000;
        }

        .bg-active {
            background: #0d6efd;
            color: #fff;
        }

        .bg-finished {
            background: #198754;
            color: #fff;
        }

        .history-card {
            background: #111;
            border: 1px solid #222;
            border-radius: 15px;
            transition: 0.3s;
        }

        .history-card:hover {
            border-color: #ffc107;
        }

        .table-luxury {
            color: #fff;
        }

        .table-luxury border-secondary td {
            vertical-align: middle;
        }
    </style>

    <div class="history-wrapper">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold text-uppercase mb-0">Riwayat <span class="text-warning">Booking</span></h2>
                    <p class="text-secondary">Lihat status penyewaan mobil Anda di sini.</p>
                </div>
                <a href="{{ route('home') }}" class="btn btn-outline-light rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i>Sewa Lagi
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success bg-dark text-success border-success mb-4">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="history-card p-4">
                <div class="table-responsive">
                    <table class="table table-luxury align-middle">
                        <thead class="text-secondary text-uppercase small">
                            <tr>
                                <th>Kode</th>
                                <th>Mobil</th>
                                <th>Supir</th>
                                <th>Durasi Sewa</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td class="fw-bold text-warning">{{ $booking->kode_booking }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $booking->car->foto) }}" width="60"
                                                class="rounded me-3">
                                            <div>
                                                <div class="fw-bold">{{ $booking->car->nama_mobil }}</div>
                                                <small class="text-secondary">{{ $booking->car->brand }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $booking->driver->nama_driver ?? 'Lepas Kunci' }}</td>
                                    <td>
                                        <div class="small">
                                            <i class="far fa-calendar-alt me-1 text-secondary"></i>
                                            {{ date('d M Y', strtotime($booking->tgl_mulai)) }}
                                            <br>
                                            <i class="fas fa-arrow-right me-1 text-secondary"
                                                style="font-size: 0.7rem;"></i>
                                            {{ date('d M Y', strtotime($booking->tgl_selesai)) }}
                                        </div>
                                    </td>
                                    <td class="fw-bold text-danger">Rp
                                        {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($booking->status_booking == 'aktif')
                                            <span class="status-badge bg-active">Berjalan</span>
                                        @elseif($booking->status_booking == 'selesai')
                                            <span class="status-badge bg-finished">Selesai</span>
                                        @else
                                            <span class="status-badge bg-pending">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="https://wa.me/628123456789?text=Halo Admin, saya ingin konfirmasi pembayaran untuk kode booking {{ $booking->kode_booking }}"
                                            class="btn btn-sm btn-warning rounded-pill px-3 fw-bold">
                                            Konfirmasi
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-secondary">
                                        <i class="fas fa-folder-open fa-3x mb-3"></i>
                                        <p>Anda belum pernah melakukan booking mobil.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
