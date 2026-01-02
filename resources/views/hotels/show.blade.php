@extends('layouts.app')

@section('content')
<div class="bg-white rounded-4 shadow-sm p-4 mb-4 d-flex justify-content-between align-items-start flex-wrap">
    <div>
        <h2 class="mb-1">{{ $hotel->name }}</h2>
        <p class="text-muted mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i>{{ $hotel->address }} – {{ $hotel->city }}</p>
        <p class="mb-0 text-secondary">{{ $hotel->description }}</p>
    </div>
    <div class="text-end">
        <div class="badge bg-primary-subtle text-primary">Kontak</div>
        <div class="mt-2"><i class="fas fa-phone me-2 text-primary"></i>{{ $hotel->phone }}</div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Tipe Kamar</h5>
            <small class="text-muted">Pilih tipe kamar yang tersedia</small>
        </div>
        <span class="badge bg-light text-primary border">{{ $hotel->roomTypes->count() }} tipe</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Tipe</th>
                    <th>Kapasitas</th>
                    <th>Harga / Malam</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach($hotel->roomTypes as $type)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $type->name }}</div>
                        <div class="text-muted small">{{ Str::limit($type->description, 70) }}</div>
                    </td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ $type->capacity }} orang</span></td>
                    <td class="fw-bold">Rp {{ number_format($type->base_price) }}</td>
                    <td>
                        @auth
                        <a href="/booking/{{ $hotel->id }}" class="btn btn-sm btn-success">Booking</a>
                        @else
                        <a href="/login" class="btn btn-link btn-sm">Login dulu</a>
                        @endauth
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
