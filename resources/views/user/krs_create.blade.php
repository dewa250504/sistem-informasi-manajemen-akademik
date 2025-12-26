@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Ambil Mata Kuliah (KRS)</h4>
        </div>
        <div class="card-body">
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- ACTION SUDAH BENAR --}}
            <form action="{{ url('/mahasiswa/krs/store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label font-weight-bold">Pilih Mata Kuliah</label>
                    <select name="matakuliah_id" class="form-control" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->id }}">
                                {{ $mk->kode_mk }} - {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PERBAIKAN: Input Semester harus ANGKA (1-8) agar Grafik IPK jalan --}}
                <div class="mb-3">
                    <label class="form-label font-weight-bold">Semester Ke-</label>
                    <select name="semester" class="form-control" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                        <option value="3">Semester 3</option>
                        <option value="4">Semester 4</option>
                        <option value="5">Semester 5</option>
                        <option value="6">Semester 6</option>
                        <option value="7">Semester 7</option>
                        <option value="8">Semester 8</option>
                    </select>
                    <small class="text-muted">Pilih semester saat Anda mengambil mata kuliah ini.</small>
                </div>

                {{-- Input Tahun Ajaran (Opsional/Hidden jika ingin otomatis) --}}
                <div class="mb-4">
                    <label class="form-label font-weight-bold">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2024/2025" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ url('/mahasiswa/krs') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan KRS</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection