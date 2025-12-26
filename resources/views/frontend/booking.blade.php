@extends('layouts.frontend')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center">Booking BarberEase</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>No HP</label>
            <input type="text" name="hp" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>Pilih Layanan</label>
            <select name="layanan_id" class="form-control" required>
                <option value="">-- Pilih Layanan --</option>
                @foreach($layanans as $layanan)
                    <option value="{{ $layanan->id }}">
                        {{ $layanan->nama }} - Rp {{ number_format($layanan->harga) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>Tanggal Booking</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="form-group mb-4">
            <label>Jam Booking</label>
            <input type="time" name="jam" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Booking Sekarang
        </button>
    </form>
</div>
@endsection
