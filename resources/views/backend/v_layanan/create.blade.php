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
    padding: 1.25rem;
}

/* Form */
.form-group {
    margin-bottom: 1rem;
}

.form-control {
    border-radius: 0.35rem;
}

/* Textarea */
textarea.form-control {
    resize: vertical;
}

/* File input */
input[type="file"].form-control {
    padding: 0.4rem;
}

/* Button */
.btn {
    border-radius: 0.35rem;
}

/* Alert error */
.alert-danger {
    border-radius: 0.35rem;
}

.alert-danger ul {
    padding-left: 1.2rem;
    margin-bottom: 0;
}
</style>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Tambah Layanan</h1>
                </div>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        
                    {{-- untuk alret pesan error --}}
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
                    {{-- untuk alret pesan error --}}

                        <form action="{{ route('backend.layanan.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Harga</label>
                                <input type="number" step="0.01" name="harga" value="{{ old('harga') }}"
                                    class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Durasi (menit)</label>
                                <input type="number" name="durasi_menit" value="{{ old('durasi_menit', 30) }}"
                                    class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label>Gambar</label>
                                <input type="file" name="gambar" accept="image/*" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                             <a href="{{ route('backend.layanan.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
