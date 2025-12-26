@extends('layouts.app') 

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        {{-- Kartu Foto & Tombol Edit --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    {{-- Cek apakah $mahasiswa ada dan punya foto --}}
                    @if($mahasiswa && $mahasiswa->foto)
                        <img src="{{ asset('uploads/mahasiswa/' . $mahasiswa->foto) }}" class="img-thumbnail rounded-circle mb-3" style="width: 180px; height: 180px; object-fit: cover;">
                    @else
                        {{-- Foto Default --}}
                        <img src="https://via.placeholder.com/180" class="img-thumbnail rounded-circle mb-3">
                    @endif
                    
                    <h5 class="font-weight-bold text-dark">{{ $user->name }}</h5>
                    <p class="text-muted mb-1">{{ $user->username }}</p>
                    {{-- Ambil Jurusan dari tabel mahasiswa (gunakan tanda tanya ?? untuk jaga-jaga jika kosong) --}}
                    <p class="text-muted small">{{ $mahasiswa->jurusan ?? '-' }}</p>

                    <hr>
                    <a href="{{ url('/mahasiswa/profil/edit') }}" class="btn btn-warning btn-block">
                        <i class="fas fa-user-edit mr-1"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>

        {{-- Kartu Detail Biodata --}}
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Biodata</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="30%" class="text-muted font-weight-bold">NBI</td>
                            <td>: {{ $user->username }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted font-weight-bold">Nama Lengkap</td>
                            <td>: {{ $user->name }}</td>
                        </tr>
                        {{-- MULAI DARI SINI GUNAKAN VARIABEL $mahasiswa --}}
                        <tr>
                            <td class="text-muted font-weight-bold">Tempat, Tgl Lahir</td>
                            <td>: {{ $mahasiswa->tempat_lahir ?? '-' }}, {{ $mahasiswa->tanggal_lahir ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted font-weight-bold">Jenis Kelamin</td>
                            <td>: {{ $mahasiswa->jenis_kelamin ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted font-weight-bold">Agama</td>
                            <td>: {{ $mahasiswa->agama ?? '-' }}</td>
                        </tr>
                        
                        <tr><td colspan="2"><hr></td></tr>

                        <tr>
                            <td class="text-muted font-weight-bold">Email</td>
                            <td>: {{ $mahasiswa->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted font-weight-bold">No. Telepon</td>
                            {{-- Pastikan nama kolom database benar (telepon) --}}
                            <td>: {{ $mahasiswa->telepon ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted font-weight-bold">Alamat</td>
                            <td>: {{ $mahasiswa->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted font-weight-bold">Provinsi</td>
                            <td>: {{ $mahasiswa->provinsi ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted font-weight-bold">Kabupaten</td>
                            <td>: {{ $mahasiswa->kabupaten ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection