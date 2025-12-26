@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Profil</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Data</h6>
        </div>
        <div class="card-body">
            {{-- Form mengarah ke route updateProfil --}}
            <form action="{{ url('/mahasiswa/profil/update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- BAGIAN 1: READONLY (Dari Tabel Users) --}}
                <div class="alert alert-secondary mb-4" role="alert">
                    <i class="fas fa-info-circle"></i> Data NBI dan Nama tidak dapat diubah. Hubungi admin jika ada kesalahan.
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-bold">NBI</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" value="{{ $user->username }}" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label font-weight-bold">Nama Lengkap</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" value="{{ $user->name }}" readonly style="background-color: #e9ecef; cursor: not-allowed;">
                    </div>
                </div>

                <hr class="my-4">

                {{-- BAGIAN 2: EDITABLE (Dari Tabel Mahasiswas) --}}
                <h6 class="font-weight-bold text-primary mb-3">Data Kontak & Alamat</h6>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        {{-- Gunakan $mahasiswa->email ?? '' --}}
                        <input type="email" name="email" class="form-control" value="{{ $mahasiswa->email ?? '' }}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">No. Telepon <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="number" name="telepon" class="form-control" value="{{ $mahasiswa->telepon ?? '' }}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <textarea name="alamat" class="form-control" rows="3" required>{{ $mahasiswa->alamat ?? '' }}</textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Provinsi <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" name="provinsi" class="form-control" value="{{ $mahasiswa->provinsi ?? '' }}" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Kabupaten/Kota <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" name="kabupaten" class="form-control" value="{{ $mahasiswa->kabupaten ?? '' }}" required>
                    </div>
                </div>
                
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Foto Profil</label>
                    <div class="col-sm-9">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="foto" name="foto">
                            <label class="custom-file-label" for="foto">Pilih file baru...</label>
                        </div>
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                    </div>
                </div>

                <div class="form-group row mt-5">
                    <div class="col-sm-9 offset-sm-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Perubahan
                        </button>
                        <a href="{{ url('/mahasiswa/profil') }}" class="btn btn-secondary ml-2">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection