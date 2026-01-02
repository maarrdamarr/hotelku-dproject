@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Booking</h1>
    @if(session('success'))
        <span class="badge bg-success">{{ session('success') }}</span>
    @endif
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="thead-light">
                    <tr>
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Hotel / Tipe</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td class="fw-bold">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->user->full_name }}<br><small class="text-muted">{{ $booking->user->email }}</small></td>
                        <td>
                            <div class="fw-semibold">{{ $booking->hotel->name }}</div>
                            @foreach($booking->rooms as $bookingRoom)
                                <div class="text-muted small">
                                    {{ $bookingRoom->room->roomType->name }} (Room {{ $bookingRoom->room->room_number }}) x {{ $bookingRoom->quantity }}
                                </div>
                            @endforeach
                        </td>
                        <td>{{ $booking->check_in->format('d M Y') }} - {{ $booking->check_out->format('d M Y') }}</td>
                        <td>Rp {{ number_format($booking->total_amount) }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $booking->status }}</span></td>
                        <td>
                            @if($booking->payment)
                                <div class="text-success fw-semibold">Lunas</div>
                                <div class="text-muted small">{{ $booking->payment->method }}</div>
                            @else
                                <span class="text-danger small">Belum bayar</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="/admin/booking/{{ $booking->id }}/confirmed" class="btn btn-sm btn-primary mb-1">Konfirmasi</a>
                            <a href="/admin/booking/{{ $booking->id }}/checked_in" class="btn btn-sm btn-warning text-white mb-1">Check-in</a>
                            <a href="/admin/booking/{{ $booking->id }}/checked_out" class="btn btn-sm btn-success mb-1">Check-out</a>
                            <a href="/admin/booking/{{ $booking->id }}/cancelled" class="btn btn-sm btn-danger mb-1">Batal</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data booking.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
