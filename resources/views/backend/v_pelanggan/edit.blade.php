@extends('layouts.backend')
@section('content')

<style>
/* wrapper halaman */
#content-wrapper {
    width: 100%;
    min-height: 100vh;
}

/* container utama */
.container-fluid {
    padding-left: 1.5rem;
    padding-right: 1.5rem;
}

/* judul halaman */
h1.h3 {
    font-weight: 400;
    margin-bottom: 0;
}

/* card form */
.card {
    background-color: #ffffff;
    border-radius: 0.35rem;
}

/* body card */
.card-body {
    padding: 1.25rem;
}

/* grup form */
.form-group {
    margin-bottom: 1rem;
}

/* label form */
.form-group label {
    font-weight: 400;
    margin-bottom: 0.5rem;
}

/* input & textarea */
.form-control {
    width: 100%;
}

/* tombol */
.btn {
    margin-top: 0.5rem;
}

/* alert error */
.alert {
    margin-bottom: 1rem;
}
</style>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Edit Pelanggan</h1>
                <a href="{{ route('backend.pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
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
                    <form action="{{ route('backend.pelanggan.update', $pelanggan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" value="{{ old('nama',$pelanggan->nama) }}" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email',$pelanggan->email) }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="hp" value="{{ old('hp',$pelanggan->hp) }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">-</option>
                                <option value="laki-laki" {{ old('gender',$pelanggan->gender)=='laki-laki'?'selected':'' }}>Laki-laki</option>
                                <option value="perempuan" {{ old('gender',$pelanggan->gender)=='perempuan'?'selected':'' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <input type="text" name="alamat" value="{{ old('alamat',$pelanggan->alamat) }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan',$pelanggan->catatan) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status',$pelanggan->status)?'selected':'' }}>Aktif</option>
                                <option value="0" {{ old('status',$pelanggan->status)?'':'selected' }}>Nonaktif</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

