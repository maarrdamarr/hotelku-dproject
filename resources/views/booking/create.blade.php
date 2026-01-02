@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Booking Hotel {{ $hotel->name }}</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Oops!</strong> Periksa kembali input Anda.
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="/booking/store">
                    @csrf
                    <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">

                    <div class="form-group mb-3">
                        <label class="form-label">Pilih Kamar</label>
                        <select name="room_id" class="form-select">
                        @foreach($hotel->rooms->where('status','available') as $room)
                            <option value="{{ $room->id }}">
                                {{ $room->roomType->name }} - Room {{ $room->room_number }} (Rp {{ number_format($room->roomType->base_price) }}/malam)
                            </option>
                        @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Check In</label>
                            <input type="date" name="check_in" class="form-control" value="{{ old('check_in') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Check Out</label>
                            <input type="date" name="check_out" class="form-control" value="{{ old('check_out') }}">
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label class="form-label">Jumlah Kamar</label>
                        <input type="number" name="quantity" value="{{ old('quantity',1) }}" class="form-control">
                    </div>

                    <button class="btn btn-primary w-100">
                        Booking Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
