@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex align-items-center">
                    <span class="badge bg-primary-subtle text-primary me-2">Langkah 2</span>
                    <h5 class="mb-0">Pembayaran</h5>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="/payment/process">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                    <div class="mb-3">
                        <p class="mb-1 text-muted">Kode Booking</p>
                        <h5 class="mb-0">{{ $booking->booking_code }}</h5>
                    </div>
                    <div class="mb-4">
                        <p class="mb-1 text-muted">Total Bayar</p>
                        <h4 class="text-primary">Rp {{ number_format($booking->total_amount) }}</h4>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="method" class="form-select">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="e-wallet">E-Wallet</option>
                        </select>
                    </div>

                    <button class="btn btn-primary w-100">Bayar Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
