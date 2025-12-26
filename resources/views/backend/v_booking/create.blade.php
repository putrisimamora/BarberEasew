@extends('layouts.backend')
@section('content')

<style>
#content-wrapper {
    min-height: 100vh;
    width: 100%;
}

.container-fluid {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

/* Judul halaman */
h1.h3 {
    font-weight: 400;
}

/* Card */
.card {
    border-radius: 0.35rem;
    background-color: #ffffff;
}

.card-body {
    padding: 1.25rem;
}

/* Form */
.form-group label {
    font-weight: 500;
}

.form-control {
    border-radius: 0.35rem;
}

/* Tombol */
.btn {
    border-radius: 0.35rem;
}

.btn-primary {
    font-weight: 500;
}

.btn-secondary {
    margin-left: 0.25rem;
}

/* Alert error */
.alert-danger {
    border-radius: 0.35rem;
    margin-bottom: 1rem;
}

/* Invalid feedback */
.invalid-feedback {
    font-size: 0.8rem;
}
</style>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-5">
                    <h1 class="h3 mb-0 text-gray-800">Tambah Booking</h1>
                </div>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Terjadi kesalahan:</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('backend.user.booking.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Nama Pelanggan</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                                    class="form-control @error('customer_name') is-invalid @enderror"
                                    placeholder="Misal: Budi Santoso" required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Nama Layanan</label>
                                <input type="text" name="service_name" value="{{ old('service_name') }}"
                                    class="form-control @error('service_name') is-invalid @enderror"
                                    placeholder="Misal: Potong + Cuci" required>
                                @error('service_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Tanggal Booking</label>
                                <input type="date" name="booking_date"
                                    value="{{ old('booking_date', now()->toDateString()) }}"
                                    class="form-control @error('booking_date') is-invalid @enderror" required>
                                @error('booking_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    @php $statusOptions = ['pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled']; @endphp
                                    @foreach ($statusOptions as $val => $label)
                                        <option value="{{ $val }}"
                                            {{ old('status', 'pending') === $val ? 'selected' : '' }}>{{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Catatan</label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3"
                                    placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('backend.user.booking.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script src="{{ asset('js/booking.js') }}"></script>
@endpush

