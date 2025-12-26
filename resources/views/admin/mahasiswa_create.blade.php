@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Data Mahasiswa (Lengkap 16 Data)</h5>
        </div>
        <div class="card-body">
            
            {{-- ================================================= --}}
            {{-- BAGIAN NOTIFIKASI ERROR (SAYA SISIPKAN DISINI) --}}
            {{-- ================================================= --}}
            
            {{-- 1. Menangkap Error System (Database/Try-Catch) --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- 2. Menangkap Error Validasi (Misal: NBI Kembar, Wajib Isi) --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Mohon Periksa Kembali Inputan Anda:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            {{-- ================================================= --}}


            <form action="{{ url('/admin/mahasiswa/store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- BAGIAN 1: AKUN & AKADEMIK (WAJIB DIISI) --}}
                <div class="alert alert-primary"><strong>1. Data Akun & Akademik</strong></div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label> NBI (Username Login) <span class="text-danger">*</span></label>
                        {{-- Saya tambahkan value="{{ old('nbi') }}" agar kalau error, isian tidak hilang --}}
                        <input type="text" name="nbi" class="form-control @error('nbi') is-invalid @enderror" 
                               required placeholder="Contoh: 146230001" value="{{ old('nbi') }}">
                    </div>
                    <div class="col-md-6">
                        <label> Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required value="{{ old('nama') }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label> Email (Penting untuk Akun) <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required placeholder="email@student.untag.ac.id" value="{{ old('email') }}">
                    </div>
                    <div class="col-md-6">
                        <label> Jurusan <span class="text-danger">*</span></label>
                        <input type="text" name="jurusan" class="form-control" required value="Teknik Informatika">
                    </div>
                </div>

                {{-- BAGIAN 2: DATA PRIBADI LENGKAP --}}
                <div class="alert alert-info mt-4"><strong>2. Data Pribadi Mahasiswa</strong></div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}">
                    </div>
                    <div class="col-md-4">
                        <label> Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
                    </div>
                    <div class="col-md-4">
                        <label> Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label> Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="2">{{ old('alamat') }}</textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label> Provinsi</label>
                        <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi') }}">
                    </div>
                    <div class="col-md-4">
                        <label> Kabupaten/Kota</label>
                        <input type="text" name="kabupaten" class="form-control" value="{{ old('kabupaten') }}">
                    </div>
                    <div class="col-md-4">
                        <label> Kode Pos</label>
                        <input type="text" name="kodepos" class="form-control" value="{{ old('kodepos') }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label> Nomor Telepon / HP</label>
                        <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}">
                    </div>
                    <div class="col-md-6">
                        <label> Tahun Masuk</label>
                        <input type="number" name="tahun_masuk" class="form-control" value="2025">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label> Nama Ayah</label>
                        <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah') }}">
                    </div>
                    <div class="col-md-4">
                        <label> Nama Ibu</label>
                        <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu') }}">
                    </div>
                    <div class="col-md-4">
                        <label> Agama</label>
                        <select name="agama" class="form-control">
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label>Foto Profil (Opsional)</label>
                    <input type="file" name="foto" class="form-control">
                    <small class="text-muted">Format: JPG/PNG, Maksimal 2MB.</small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success btn-lg">SIMPAN DATA LENGKAP</button>
                    <a href="{{ url('/admin/mahasiswa') }}" class="btn btn-secondary">Batal / Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection