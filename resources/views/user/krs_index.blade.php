@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Kartu Rencana Studi (KRS)</h3>
        
        <div class="d-flex gap-2">
            {{-- TOMBOL EXPORT EXCEL --}}
            <a href="{{ url('/mahasiswa/krs/export-excel') }}" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>

            {{-- TOMBOL EXPORT PDF --}}
            <a href="{{ url('/mahasiswa/krs/export-pdf') }}" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>

            {{-- TOMBOL AMBIL BARU --}}
            <a href="{{ url('/mahasiswa/krs/create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ambil MK Baru
            </a>
        </div>
    </div>

    {{-- Pesan Sukses/Error --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Mata Kuliah Diambil</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Semester</th>
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th class="text-center">SKS</th>
                        <th class="text-center">Status Nilai</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalSks = 0; @endphp
                    
                    @forelse($krs as $item)
                        {{-- Hitung Total SKS --}}
                        @php 
                            // Cek agar tidak error jika matakuliah terhapus
                            $sks = $item->matakuliah->sks ?? 0;
                            $totalSks += $sks; 
                        @endphp

                    <tr>
                        <td class="text-center">{{ $item->semester_ditempuh }}</td>
                        {{-- Mengambil data dari relasi matakuliah --}}
                        <td>{{ $item->matakuliah->kode_mk ?? '-' }}</td>
                        <td>{{ $item->matakuliah->nama_matakuliah ?? 'Data MK Hilang' }}</td>
                        <td class="text-center">{{ $sks }}</td>
                        
                        <td class="text-center">
                            @if($item->nilai_huruf)
                                <span class="badge bg-success">{{ $item->nilai_huruf }}</span>
                            @else
                                <span class="badge bg-secondary">Belum Dinilai</span>
                            @endif
                        </td>
                        
                        <td class="text-center">
                            {{-- Tombol Hapus (Batalkan KRS) --}}
                            <a href="{{ url('/mahasiswa/krs/delete/'.$item->id) }}" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin membatalkan mata kuliah ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Anda belum mengambil mata kuliah (KRS) semester ini.
                        </td>
                    </tr>
                    @endforelse
                    
                    {{-- Baris Total --}}
                    @if($krs->count() > 0)
                    <tr class="table-info">
                        <td colspan="3" class="text-end fw-bold">Total SKS Diambil</td>
                        <td class="text-center fw-bold">{{ $totalSks }}</td>
                        <td colspan="2"></td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection