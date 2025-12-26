@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Mahasiswa</h3>
        <a href="{{ url('/admin/mahasiswa/create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Mahasiswa
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-3 shadow-sm">
        {{-- Form Pencarian --}}
        <form action="{{ url('/admin/mahasiswa') }}" method="GET" class="mb-3">
            <div class="input-group" style="width: 300px;">
                <input type="text" name="search" class="form-control" placeholder="Cari Nama/NBI..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NBI</th>
                        <th>Nama Lengkap</th>
                        <th>Jurusan</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $index => $mhs)
                    <tr>
                        {{-- Logika Nomor Urut agar berlanjut di halaman ke-2 dst --}}
                        <td>{{ $mahasiswa->firstItem() + $index }}</td>
                        <td>{{ $mhs->nbi }}</td>
                        <td>{{ $mhs->nama }}</td>
                        <td>{{ $mhs->jurusan }}</td>
                        <td>{{ $mhs->email }}</td>
                        <td>
                            <a href="{{ url('/admin/mahasiswa/edit/'.$mhs->nbi) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/admin/mahasiswa/delete/'.$mhs->nbi) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- === BAGIAN PAGINATION (PENTING) === --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $mahasiswa->firstItem() }} sampai {{ $mahasiswa->lastItem() }} dari {{ $mahasiswa->total() }} data
            </small>
            
            {{-- Ini yang memunculkan tombol angka 1, 2, Next --}}
            <div>
                {{ $mahasiswa->withQueryString()->links() }}
            </div>
        </div>
        {{-- =================================== --}}

    </div>
</div>
@endsection