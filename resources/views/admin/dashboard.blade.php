@extends('layouts.app')

@section('content')
<div class="container-fluid">
    
    {{-- JUDUL & TOMBOL TAMBAH --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Dashboard Admin</h3>
            <p class="text-muted">Selamat datang, kelola akun mahasiswa di sini.</p>
        </div>
        <div>
            {{-- INI TOMBOL YANG ANDA CARI --}}
            {{-- Mengarah ke form tambah yang sudah ada --}}
            <a href="{{ url('admin/mahasiswa/create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-user-plus"></i> + Tambah Akun Mahasiswa
            </a>
        </div>
    </div>

    {{-- KARTU STATISTIK (Pemanis) --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Mahasiswa</h5>
                    <h2>{{ $jumlahMahasiswa }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Mata Kuliah</h5>
                    <h2>{{ $jumlahMatkul }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TAMBAHKAN INI: Untuk Menangkap Error Validasi (Misal: NBI Kembar/Kosong) --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa Kembali Inputan Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TABEL DATA MAHASISWA --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Akun User Mahasiswa</h5>
        </div>
        <div class="card-body">
            {{-- Form Pencarian Kecil --}}
            <form action="{{ url('admin/dashboard') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari Nama atau NBI..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Foto</th>
                            <th>NBI (Username)</th>
                            <th>Nama Mahasiswa</th>
                            <th>Password Default</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswa as $m)
                        <tr>
                            <td>
                                @if($m->foto)
                                    <img src="{{ asset($m->foto) }}" width="40" class="rounded-circle">
                                @else
                                    <span class="badge bg-secondary">No Pic</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ $m->nbi }}</td>
                            <td>{{ $m->nama }}</td>
                            <td><span class="badge bg-warning text-dark">123456</span></td>
                            <td>
                                {{-- === TOMBOL BARU: INPUT NILAI (HIJAU) === --}}
                                <a href="{{ url('admin/nilai/'.$m->nbi) }}" class="btn btn-sm btn-success" title="Input Nilai">
                                    <i class="fas fa-pen"></i> Nilai
                                </a>

                                {{-- Tombol Edit (Biru) --}}
                                <a href="{{ url('admin/mahasiswa/edit/'.$m->nbi) }}" class="btn btn-sm btn-info text-white">Edit</a>
                                
                                {{-- Tombol Hapus (Merah) --}}
                                <a href="{{ url('admin/mahasiswa/delete/'.$m->nbi) }}" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Hapus user ini?')">Hapus</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada data. Silakan klik tombol Tambah di atas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="mt-3">
                {{ $mahasiswa->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection