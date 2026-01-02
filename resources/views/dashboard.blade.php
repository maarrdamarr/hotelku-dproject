@extends('layouts.app')

@section('content')
@php
    $statusStyles = [
        'pending' => 'bg-warning text-dark',
        'confirmed' => 'bg-success',
        'checked_in' => 'bg-primary',
        'checked_out' => 'bg-secondary',
        'cancelled' => 'bg-danger',
    ];
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div class="text-muted small">Peran: {{ ucfirst($role) }}</div>
    </div>
    <div class="d-flex gap-2">
        @if(in_array($role, ['admin','kasir']))
            <a href="/admin/bookings" class="btn btn-primary btn-sm"><i class="fas fa-list me-1"></i>Kelola Booking</a>
            <a href="/admin/payments" class="btn btn-outline-primary btn-sm"><i class="fas fa-money-bill-wave me-1"></i>Pembayaran</a>
        @else
            <a href="/" class="btn btn-outline-primary btn-sm"><i class="fas fa-building me-1"></i>Cari Hotel</a>
            <a href="/my-bookings" class="btn btn-primary btn-sm"><i class="fas fa-receipt me-1"></i>Booking Saya</a>
        @endif
    </div>
</div>

@if(in_array($role, ['admin','kasir']))
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Hotel</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalHotel }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Booking</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBooking }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Belum Dibayar</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingPayments }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
            <a href="/admin/bookings" class="small text-primary">Lihat semua</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Kode</th>
                            <th>Tamu</th>
                            <th>Hotel</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestBookings as $booking)
                            @php
                                $status = $booking->status;
                                $badge = $statusStyles[$status] ?? 'bg-light text-dark';
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $booking->booking_code }}</td>
                                <td>
                                    <div class="small text-gray-800">{{ $booking->user->full_name ?? '-' }}</div>
                                    <div class="small text-muted">{{ $booking->user->email ?? '' }}</div>
                                </td>
                                <td>{{ $booking->hotel->name ?? '-' }}</td>
                                <td><span class="badge {{ $badge }}">{{ ucwords(str_replace('_',' ', $status)) }}</span></td>
                                <td>
                                    @if($booking->payment && $booking->payment->status === 'completed')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Bayar</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas booking.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Booking</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $customerStats['total'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Pembayaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $customerStats['unpaid'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-credit-card fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Terkonfirmasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $customerStats['confirmed'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Booking Terbaru</h6>
                    <a href="/my-bookings" class="small text-primary">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Hotel</th>
                                    <th>Status</th>
                                    <th>Pembayaran</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($myBookings as $booking)
                                    @php
                                        $status = $booking->status;
                                        $badge = $statusStyles[$status] ?? 'bg-light text-dark';
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $booking->booking_code }}</td>
                                        <td>
                                            <div class="small text-gray-800">{{ $booking->hotel->name ?? '-' }}</div>
                                            <div class="small text-muted">{{ $booking->check_in?->format('d M') }} - {{ $booking->check_out?->format('d M') }}</div>
                                        </td>
                                        <td><span class="badge {{ $badge }}">{{ ucwords(str_replace('_',' ', $status)) }}</span></td>
                                        <td>
                                            @if($booking->payment && $booking->payment->status === 'completed')
                                                <span class="badge bg-success">Lunas</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Belum Bayar</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if(! $booking->payment)
                                                <a href="/payment/{{ $booking->id }}" class="btn btn-sm btn-primary">Bayar</a>
                                            @else
                                                <a href="/my-bookings" class="btn btn-sm btn-outline-primary">Detail</a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada booking. Yuk pesan hotel.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4 border-0">
                <div class="card-body">
                    <h6 class="fw-bold text-primary mb-2">Mulai booking</h6>
                    <p class="text-muted small mb-3">Pilih hotel favorit, tentukan tanggal, dan selesaikan pembayaran langsung dari dashboard.</p>
                    <div class="d-grid gap-2">
                        <a href="/" class="btn btn-primary"><i class="fas fa-search me-2"></i>Cari Hotel</a>
                        <a href="/my-bookings" class="btn btn-outline-primary"><i class="fas fa-list me-2"></i>Lihat Booking Saya</a>
                    </div>
                </div>
            </div>
            <div class="card shadow border-0">
                <div class="card-body">
                    <h6 class="fw-bold text-secondary mb-2">Tips singkat</h6>
                    <ul class="list-unstyled mb-0 small text-muted">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Bayar sebelum check-in agar kamar aman.</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Gunakan role kasir/admin untuk bantu pembayaran.</li>
                        <li><i class="fas fa-check text-success me-2"></i>Hubungi resepsionis untuk perubahan jadwal.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
