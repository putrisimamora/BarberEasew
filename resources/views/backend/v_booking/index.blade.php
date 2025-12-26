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

.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e3e6f0;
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
}

.table td {
    vertical-align: middle;
}

/* Badge status */
.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.6em;
    border-radius: 0.35rem;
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
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-5">
                <h1 class="h3 mb-0 text-gray-800">Booking</h1>
                <a href="{{ route('backend.user.booking.create') }}" class="btn btn-primary">Tambah Booking</a>
            </div>
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Booking</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nama Pelanggan</th>
                                    <th>Layanan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($items as $row)
                                    <tr>
                                        <td>{{ $row->customer_name }}</td>
                                        <td>{{ $row->service_name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($row->booking_date)->format('d/m/Y') }}</td>
                                        <td>
                                            @php
                                                $badge = [
                                                    'pending' => 'badge-warning',
                                                    'confirmed' => 'badge-primary',
                                                    'completed' => 'badge-success',
                                                    'cancelled' => 'badge-danger',
                                                ][$row->status] ?? 'badge-secondary';
                                            @endphp
                                            <span class="badge {{ $badge }} text-uppercase">{{ $row->status }}</span>
                                        </td>
                                        <td class="d-flex">
                                            <a href="{{ route('backend.user.booking.edit', $row->id) }}" class="btn btn-sm btn-warning mr-2">Edit</a>
                                            <form action="{{ route('backend.user.booking.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus booking ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada data</td>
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
@push('scripts')
<script>
$(document).ready(function () {

    // Aktifkan DataTable jika belum
    if (!$.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable({
            pageLength: 5,
            lengthChange: false,
            language: {
                search: "Cari:",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    next: "›",
                    previous: "‹"
                }
            }
        });
    }

    // Highlight baris saat hover
    $('#dataTable tbody tr').hover(
        function () {
            $(this).css('background-color', '#f8f9fc');
        },
        function () {
            $(this).css('background-color', '');
        }
    );

    // Konfirmasi hapus versi JS (backup selain confirm HTML)
    $('form').on('submit', function (e) {
        if (!confirm('Yakin ingin menghapus booking ini?')) {
            e.preventDefault();
        }
    });

    // Warna badge status (penguatan visual)
    $('.badge').each(function () {
        let status = $(this).text().toLowerCase();

        if (status === 'pending') {
            $(this).addClass('badge-warning');
        } else if (status === 'confirmed') {
            $(this).addClass('badge-primary');
        } else if (status === 'completed') {
            $(this).addClass('badge-success');
        } else if (status === 'cancelled') {
            $(this).addClass('badge-danger');
        }
    });

});
</script>
@endpush

