@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Input Nilai Mahasiswa</h1>
        <a href="{{ url('/admin/dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Biodata Mahasiswa</h6>
        </div>
        <div class="card-body">
            <table class="table table-borderless" style="max-width: 500px;">
                <tr>
                    <td width="150">Nama</td>
                    <td>: <strong>{{ $mhs->nama }}</strong></td>
                </tr>
                <tr>
                    <td>NBI</td>
                    <td>: {{ $mhs->nbi }}</td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td>: {{ $mhs->jurusan }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Kuliah (KRS)</h6>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>Semester</th>
                            <th>Kode MK</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Nilai Saat Ini</th>
                            <th>Aksi (Update Nilai)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($krs as $item)
                        <tr>
                            <td class="text-center">{{ $item->semester_ditempuh }}</td>
                            <td>{{ $item->matakuliah->kode_mk ?? '-' }}</td>
                            <td>{{ $item->matakuliah->nama_matakuliah ?? 'Nama Matkul Tidak Ditemukan' }}</td>
                            <td class="text-center">{{ $item->matakuliah->sks ?? 0 }}</td>
                            <td class="text-center font-weight-bold">
                                @if($item->nilai_huruf)
                                    <span class="badge badge-success" style="font-size: 14px;">{{ $item->nilai_huruf }}</span>
                                @else
                                    <span class="badge badge-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                {{-- Form Input Nilai --}}
                                <form action="{{ url('/admin/nilai/update') }}" method="POST" class="form-inline">
                                    @csrf
                                    <input type="hidden" name="krs_id" value="{{ $item->id }}">
                                    
                                    <select name="nilai_huruf" class="form-control form-control-sm mr-2" required>
                                        <option value="" disabled selected>Pilih...</option>
                                        <option value="A" {{ $item->nilai_huruf == 'A' ? 'selected' : '' }}>A (4.0)</option>
                                        <option value="A-" {{ $item->nilai_huruf == 'A-' ? 'selected' : '' }}>A- (3.75)</option>
                                        <option value="B+" {{ $item->nilai_huruf == 'B+' ? 'selected' : '' }}>B+ (3.50)</option>
                                        <option value="B" {{ $item->nilai_huruf == 'B' ? 'selected' : '' }}>B (3.00)</option>
                                        <option value="C" {{ $item->nilai_huruf == 'C' ? 'selected' : '' }}>C (2.00)</option>
                                        <option value="D" {{ $item->nilai_huruf == 'D' ? 'selected' : '' }}>D (1.00)</option>
                                        <option value="E" {{ $item->nilai_huruf == 'E' ? 'selected' : '' }}>E (0.00)</option>
                                    </select>
                                    
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Mahasiswa ini belum mengambil KRS.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection