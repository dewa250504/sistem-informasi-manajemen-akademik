@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3>Data Dosen</h3>
    
    {{-- Tombol Tambah --}}
    <a href="{{ url('/admin/dosen/create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Dosen
    </a>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-3 shadow-sm">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Kode Dosen</th>
                    <th>Nama Dosen</th>
                    <th>Prodi</th>
                    <th>Fakultas</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dosens as $index => $d)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $d->kodedsn }}</td>
                    <td>{{ $d->namadsn }}</td>
                    <td>{{ $d->prodi }}</td>
                    <td>{{ $d->fakultas }}</td>
                    <td>{{ $d->alamat }}</td>
                    <td>
                        {{-- Tombol Hapus --}}
                        <form action="{{ url('/admin/dosen/delete/'.$d->kodedsn) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus dosen ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data dosen.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection