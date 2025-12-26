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

/* Header */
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
    background-color: #f8f9fc;
    font-weight: 600;
    vertical-align: middle;
}

.table td {
    vertical-align: middle;
}

/* Image thumbnail */
.img-thumbnail {
    border-radius: 0.35rem;
    max-height: 50px;
}

/* Badge status */
.badge-success {
    background-color: #1cc88a;
}

.badge-secondary {
    background-color: #858796;
}

/* Action buttons */
.btn-sm {
    border-radius: 0.35rem;
}

/* Alert */
.alert-success {
    border-radius: 0.35rem;
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-5">
                <h1 class="h3 mb-0 text-gray-800">Layanan</h1>
                <a href="{{ route('backend.layanan.create') }}" class="btn btn-primary">Tambah Layanan</a>
            </div>
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Layanan</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nama</th>
                                    <th>Harga</th>
                                    <th>Durasi (menit)</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $row)
                                    <tr>
                                        <td>
                                            @if($row->gambar)
                                                <img src="{{ asset('storage/'.$row->gambar) }}" alt="Gambar" style="height:50px" class="img-thumbnail">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $row->nama }}</td>
                                        <td>Rp {{ number_format($row->harga, 2, ',', '.') }}</td>
                                        <td>{{ $row->durasi_menit }}</td>
                                        <td>
                                            <span class="badge {{ $row->status ? 'badge-success' : 'badge-secondary' }}">{{ $row->status ? 'Aktif' : 'Nonaktif' }}</span>
                                        </td>
                                        <td class="d-flex">
                                            <a href="{{ route('backend.layanan.edit', $row->id) }}" class="btn btn-sm btn-warning mr-2">Edit</a>
                                            <form action="{{ route('backend.layanan.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{-- {{ $items->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
