@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Data Mahasiswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Saya</li>
    </ol>

    {{-- Alert Sukses --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card shadow-sm border-0 rounded-3 mb-5">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="m-0 font-weight-bold"><i class="fas fa-user-edit me-2"></i>Edit Data Pribadi</h5>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('mahasiswa.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 

                {{-- BAGIAN 1: DATA AKUN & AKADEMIK (READ ONLY / TIDAK BISA DIEDIT) --}}
                <div class="mb-4">
                    <h6 class="text-uppercase text-secondary fw-bold border-bottom pb-2 mb-3">
                        <i class="fas fa-lock me-2"></i>Data Akademik (Tidak Dapat Diubah)
                    </h6>
                    
                    <div class="row g-3">
                        {{-- NBI: Memanggil data 'nbi' atau 'email' jika dijadikan username --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">NBI (Username)</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->nbi ?? $user->username }}" readonly>
                        </div>
                        
                        {{-- Nama Lengkap --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->name ?? $user->nama_lengkap }}" readonly>
                        </div>

                        {{-- Jurusan --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jurusan</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->jurusan ?? 'Teknik Informatika' }}" readonly>
                        </div>

                        {{-- Dosen Wali --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Dosen Wali</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->dosen_wali ?? '-' }}" readonly>
                        </div>
                    </div>
                </div>

                {{-- BAGIAN 2: DATA PRIBADI (DAPAT DIEDIT SEBAGIAN) --}}
                <div class="mb-4 mt-5">
                    <h6 class="text-uppercase text-primary fw-bold border-bottom pb-2 mb-3">
                        <i class="fas fa-pen me-2"></i>Data Pribadi (Dapat Diubah)
                    </h6>

                    <div class="row g-3">
                        {{-- Email --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            {{-- Fungsi old() menjaga agar tulisan tidak hilang jika salah input --}}
                            <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}">
                        </div>

                        {{-- Telepon --}}
                        <div class="col-md-6">
                            <label for="telepon" class="form-label fw-semibold">Nomor Telepon / HP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="telepon" value="{{ old('telepon', $user->telepon) }}">
                        </div>

                        {{-- Alamat --}}
                        <div class="col-12">
                            <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="alamat" rows="2">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>

                        {{-- Provinsi, Kota, Kode Pos --}}
                        <div class="col-md-4">
                            <label for="provinsi" class="form-label fw-semibold">Provinsi</label>
                            <input type="text" class="form-control" name="provinsi" value="{{ old('provinsi', $user->provinsi) }}">
                        </div>
                        <div class="col-md-4">
                            <label for="kabupaten" class="form-label fw-semibold">Kabupaten/Kota</label>
                            <input type="text" class="form-control" name="kabupaten" value="{{ old('kabupaten', $user->kabupaten) }}">
                        </div>
                        <div class="col-md-4">
                            <label for="kode_pos" class="form-label fw-semibold">Kode Pos</label>
                            <input type="text" class="form-control" name="kode_pos" value="{{ old('kode_pos', $user->kode_pos) }}">
                        </div>

                        {{-- Agama (Dropdown Otomatis Terpilih) --}}
                        <div class="col-md-6">
                            <label for="agama" class="form-label fw-semibold">Agama</label>
                            <select class="form-select" name="agama">
                                <option value="Islam" {{ (old('agama', $user->agama) == 'Islam') ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ (old('agama', $user->agama) == 'Kristen') ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ (old('agama', $user->agama) == 'Katolik') ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ (old('agama', $user->agama) == 'Hindu') ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ (old('agama', $user->agama) == 'Buddha') ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu" {{ (old('agama', $user->agama) == 'Konghucu') ? 'selected' : '' }}>Konghucu</option>
                            </select>
                        </div>

                        {{-- READ ONLY: Tempat & Tanggal Lahir --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted">Tempat Lahir</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->tempat_lahir }}" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-muted">Tanggal Lahir</label>
                            <input type="text" class="form-control bg-light" value="{{ $user->tanggal_lahir }}" readonly>
                        </div>
                        
                        {{-- Nama Orang Tua (Readonly atau Editable - sesuaikan kebutuhan) --}}
                        <div class="col-md-6">
                             <label class="form-label fw-semibold text-muted">Nama Ayah</label>
                             <input type="text" class="form-control bg-light" value="{{ $user->nama_ayah }}" readonly>
                        </div>
                         <div class="col-md-6">
                             <label class="form-label fw-semibold text-muted">Nama Ibu</label>
                             <input type="text" class="form-control bg-light" value="{{ $user->nama_ibu }}" readonly>
                        </div>
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection