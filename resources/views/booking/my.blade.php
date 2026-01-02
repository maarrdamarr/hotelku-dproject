@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 text-gray-800">Booking Saya</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($bookings->isEmpty())
    <div class="alert alert-light border">Belum ada booking. Mulai dari <a href="/" class="fw-semibold">daftar hotel</a>.</div>
@else
    <div class="row g-3">
    @foreach($bookings as $booking)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted small">Kode Booking</div>
                            <div class="fw-bold">{{ $booking->booking_code }}</div>
                        </div>
                        <span class="badge bg-secondary text-uppercase">{{ $booking->status }}</span>
                    </div>
                    <div class="mb-2">
                        <div class="fw-semibold">{{ $booking->hotel->name }}</div>
                        <div class="text-muted small">{{ $booking->check_in->format('d M Y') }} – {{ $booking->check_out->format('d M Y') }}</div>
                    </div>
                    <div class="text-primary fw-bold mb-3">Rp {{ number_format($booking->total_amount) }}</div>
                    <div class="d-flex align-items-center gap-2 flex-wrap mt-auto">
                        @if(!$booking->payment)
                            <a href="/payment/{{ $booking->id }}" class="btn btn-sm btn-success w-100">Bayar</a>
                        @else
                            <span class="badge bg-success w-100">Lunas</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    </div>
@endif
@endsection
