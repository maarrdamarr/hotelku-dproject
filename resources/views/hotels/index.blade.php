@extends('layouts.app')

@section('content')
<div class="bg-gradient-primary text-white rounded-4 p-4 p-md-5 mb-4 shadow-sm position-relative overflow-hidden">
    <div class="position-absolute end-0 top-0 opacity-25 display-1 pe-4">🏨</div>
    <h1 class="h3 mb-2">Temukan Hotel Terbaik</h1>
    <p class="mb-0">Pilih hotel favorit, cek tipe kamar, dan lakukan booking dalam hitungan detik.</p>
</div>

@if($hotels->isEmpty())
    <div class="alert alert-light border">Belum ada hotel terdaftar.</div>
@else
<div class="row g-4">
@foreach($hotels as $hotel)
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div>
                        <h5 class="card-title mb-1">{{ $hotel->name }}</h5>
                        <span class="badge bg-light text-primary border">{{ $hotel->city }}</span>
                    </div>
                    <span class="text-muted"><i class="fas fa-phone me-1"></i>{{ $hotel->phone }}</span>
                </div>
                <p class="card-text text-muted flex-grow-1">{{ Str::limit($hotel->description,110) }}</p>
                <a href="/hotel/{{ $hotel->id }}" class="btn btn-primary w-100 mt-3">
                    <i class="fas fa-arrow-right me-2"></i>Lihat Detail
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>
@endif
@endsection
