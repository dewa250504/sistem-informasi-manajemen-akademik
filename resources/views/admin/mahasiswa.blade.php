@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Data Mahasiswa</h3>
        {{-- Tombol Export (Opsional, sesuai controller Anda) --}}
        <div>
            <a href="{{ url('admin/export-pdf') }}" class="btn btn-danger btn-sm">PDF</a>
            <a href="{{ url('admin/export-excel') }}" class="btn btn-success btn-sm">Excel</a>
        </div>
    </div>

    {{-- Pesan Sukses jika ada --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row mb-3">
                {{-- Tombol Tambah --}}
                <div class="col-md-6">
                    <a href="{{ url('admin/mahasiswa/create') }}" class="btn btn-primary">
                        + Tambah Mahasiswa
                    </a>
                </div>

                {{-- Form Pencarian --}}
                <div class="col-md-6">
                    <form action="{{ url('admin/mahasiswa') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" 
                               placeholder="Cari NBI atau Nama..." 
                               value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary">Cari</button>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Foto</th>
                            <th width="15%">NBI</th>
                            <th>Nama</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswa as $key => $m)
                        <tr>
                            {{-- Penomoran halaman (agar nomor berlanjut saat pindah page) --}}
                            <td>{{ $mahasiswa->firstItem() + $key }}</td>
                            
                            {{-- Menampilkan Foto --}}
                            <td>
                                @if($m->foto)
                                    <img src="{{ asset($m->foto) }}" alt="Foto" width="50" class="img-thumbnail">
                                @else
                                    <span class="badge bg-secondary">No IMG</span>
                                @endif
                            </td>
                            
                            <td>{{ $m->nbi }}</td>
                            <td>{{ $m->nama }}</td>
                            
                            {{-- Tombol Aksi --}}
                            <td>
                                <a href="{{ url('admin/mahasiswa/edit/'.$m->nbi) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <a href="{{ url('admin/mahasiswa/delete/'.$m->nbi) }}" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus data {{ $m->nama }}? Data tidak bisa dikembalikan.')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-3">
                                <em>Belum ada data mahasiswa. Silakan tambah data baru.</em>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Navigasi Halaman (Pagination) --}}
            <div class="mt-3 d-flex justify-content-end">
                {{ $mahasiswa->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection