@extends('layouts.backend')
@section('content')

<style>

#content-wrapper {
    min-height: 100vh;
    width: 100%;
}

/* Container */
.container-fluid {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

/* Judul halaman */
.d-sm-flex h1.h3 {
    font-weight: 400;
}

/* Card */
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

/* Button */
.btn {
    border-radius: 0.35rem;
    min-width: 130px;
}

/* Dropdown */
select.form-control {
    cursor: pointer;
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Edit Pembayaran</h1>
                <a href="{{ route('backend.user.pembayaran.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="{{ route('backend.user.pembayaran.update', $pembayaran->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Nama Pembayar</label>
                            <input type="text" name="payer_name" class="form-control" value="{{ $pembayaran->payer_name }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah</label>
                            <input type="number" step="0.01" name="amount" class="form-control" value="{{ $pembayaran->amount }}" required>
                        </div>
                        <div class="form-group">
                            <label>Metode</label>
                            <select name="method" class="form-control" required>
                                <option value="cash" {{ $pembayaran->method=='cash'?'selected':'' }}>Cash</option>
                                <option value="transfer" {{ $pembayaran->method=='transfer'?'selected':'' }}>Transfer</option>
                                <option value="ewallet" {{ $pembayaran->method=='ewallet'?'selected':'' }}>E-Wallet</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="unpaid" {{ $pembayaran->status=='unpaid'?'selected':'' }}>Unpaid</option>
                                <option value="paid" {{ $pembayaran->status=='paid'?'selected':'' }}>Paid</option>
                                <option value="refunded" {{ $pembayaran->status=='refunded'?'selected':'' }}>Refunded</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Pembayaran</label>
                            <input type="date" name="payment_date" class="form-control" value="{{ $pembayaran->payment_date }}">
                        </div>
                        <div class="form-group">
                            <label>ID Booking (opsional)</label>
                            <input type="number" name="booking_id" class="form-control" value="{{ $pembayaran->booking_id }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
