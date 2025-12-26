@extends('layouts.backend')
@section('content')

<style>

#content-wrapper {
    min-height: 100vh;
    width: 100%;
}

/* Container spacing */
.container-fluid {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

/* Page title */
.d-sm-flex h1.h3 {
    font-weight: 400;
}

/* Card styling */
.card {
    border-radius: 0.35rem;
    background-color: #ffffff;
}

.card-body {
    padding: 1.5rem;
}

/* Form */
.form-group label {
    font-weight: 600;
    color: #4e73df;
}

.form-control {
    border-radius: 0.35rem;
}

/* Buttons */
.btn {
    border-radius: 0.35rem;
    min-width: 100px;
}

.btn-secondary {
    margin-left: 0.25rem;
}

/* Select dropdown */
select.form-control {
    cursor: pointer;
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-5">
                <h1 class="h3 mb-0 text-gray-800">Tambah Pembayaran</h1>
            </div>
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="{{ route('backend.user.pembayaran.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Nama Pembayar</label>
                            <input type="text" name="payer_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" step="0.01" name="amount" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Metode</label>
                            <select name="method" class="form-control" required>
                                <option value="cash">Cash</option>
                                <option value="transfer">Transfer</option>
                                <option value="ewallet">E-Wallet</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="unpaid">Unpaid</option>
                                <option value="paid">Paid</option>
                                <option value="refunded">Refunded</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Pembayaran</label>
                            <input type="date" name="payment_date" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>ID Booking (opsional)</label>
                            <input type="number" name="booking_id" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('backend.user.pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
