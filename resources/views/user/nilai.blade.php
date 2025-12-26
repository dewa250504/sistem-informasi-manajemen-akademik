@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Transkrip Nilai Sementara</h4>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Semester</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalSks = 0; @endphp
                        @forelse($krs as $index => $data)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $data->matakuliah->kode_mk ?? '-' }}</td>
                                <td>{{ $data->matakuliah->nama_matakuliah ?? '-' }}</td>
                                <td>{{ $data->matakuliah->sks ?? 0 }}</td>
                                <td>{{ $data->semester }}</td>
                                {{-- Kolom nilai ini statis dulu, atau ambil dari kolom 'nilai' di tabel krs jika ada --}}
                                <td class="fw-bold text-center">
                                    {{ $data->nilai ?? '-' }} 
                                </td>
                            </tr>
                            @php $totalSks += $data->matakuliah->sks ?? 0; @endphp
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data nilai / mata kuliah yang diambil.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">Total SKS yang Diambil</td>
                            <td>{{ $totalSks }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-3">
                <a href="{{ url('/mahasiswa/dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection