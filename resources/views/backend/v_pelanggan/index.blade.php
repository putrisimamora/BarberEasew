@extends('layouts.backend')
@section('content')

<style>
/* wrapper halaman */
#content-wrapper {
    min-height: 100vh;
    width: 100%;
}

/* container utama */
.container-fluid {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

/* judul halaman */
h1.h3 {
    font-weight: 400;
}

/* card utama */
.card {
    border-radius: 0.35rem;
    background-color: #ffffff;
}

/* header card */
.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e3e6f0;
}

/* body card */
.card-body {
    padding: 1.25rem;
}

/* tabel */
.table {
    margin-bottom: 0;
}

/* badge status */
.badge {
    padding: 0.4em 0.6em;
    font-size: 90%;
}

/* tombol aksi */
.btn-sm {
    font-size: 0.8rem;
}

/* alert sukses */
.alert {
    margin-bottom: 1rem;
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-5">
                <h1 class="h3 mb-0 text-gray-800">Pelanggan</h1>
                <a href="{{ route('backend.pelanggan.create') }}" class="btn btn-primary">Tambah Pelanggan</a>
            </div>
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Pelanggan</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No HP</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $row)
                                    <tr>
                                        <td>{{ $row->nama }}</td>
                                        <td>{{ $row->email }}</td>
                                        <td>{{ $row->hp }}</td>
                                        <td>
                                            <span class="badge {{ $row->status ? 'badge-success' : 'badge-secondary' }}">{{ $row->status ? 'Aktif' : 'Nonaktif' }}</span>
                                        </td>
                                        <td class="d-flex">
                                            <a href="{{ route('backend.pelanggan.edit', $row->id) }}" class="btn btn-sm btn-warning mr-2">Edit</a>
                                            <form action="{{ route('backend.pelanggan.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus pelanggan ini?')">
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
                        {{-- {{ $items->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

