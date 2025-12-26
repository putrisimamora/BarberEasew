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
    color: #4e73df; /* biru cerah */
}

/* Card */
.card {
    border-radius: 0.35rem;
    background-color: #ffffff;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,.15);
}

.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e3e6f0;
    color: #4e73df;
}

.card-body {
    padding: 1.25rem;
}

/* Table */
.table {
    margin-bottom: 0;
}

.table th {
    vertical-align: middle;
    font-weight: 600;
    color: #4e73df;
}

.table td {
    vertical-align: middle;
}

/* Badge status */
.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.6em;
    border-radius: 0.35rem;
    text-transform: uppercase;
}

/* Warna badge pembayaran */
.badge-paid {
    background-color: #1cc88a; /* hijau cerah */
    color: #fff;
}
.badge-unpaid {
    background-color: #f6c23e; /* kuning cerah */
    color: #fff;
}
.badge-refunded {
    background-color: #e74a3b; /* merah cerah */
    color: #fff;
}

/* Button */
.btn {
    border-radius: 0.35rem;
}

.btn-sm {
    font-size: 0.8rem;
}

/* Alert */
.alert-success {
    border-radius: 0.35rem;
}

/* Aksi column */
td.d-flex {
    gap: 0.4rem;
}

/* Highlight row saat hover */
.table tbody tr:hover {
    background-color: #f8f9fc;
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-5">
                <h1 class="h3 mb-0 text-gray-800">Pembayaran</h1>
                <a href="{{ route('backend.user.pembayaran.create') }}" class="btn btn-primary">
                    Tambah Pembayaran
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nama Pembayar</th>
                                    <th>Jumlah</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($items as $row)
                                    <tr>
                                        <td>{{ $row->payer_name }}</td>
                                        <td>Rp {{ number_format($row->amount, 2, ',', '.') }}</td>
                                        <td>{{ ucfirst($row->method) }}</td>
                                        <td>
                                            @php
                                                $badgeClass = [
                                                    'paid' => 'badge-paid',
                                                    'unpaid' => 'badge-unpaid',
                                                    'refunded' => 'badge-refunded',
                                                ][$row->status] ?? 'badge-secondary';
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">
                                                {{ $row->status }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $row->payment_date
                                                ? \Carbon\Carbon::parse($row->payment_date)->format('d/m/Y')
                                                : '-' }}
                                        </td>
                                        <td class="d-flex">
                                            <a href="{{ route('backend.user.pembayaran.edit', $row->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>
                                            <form action="{{ route('backend.user.pembayaran.destroy', $row->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus pembayaran ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada data
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
