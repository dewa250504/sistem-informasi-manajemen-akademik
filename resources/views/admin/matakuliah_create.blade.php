@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Mata Kuliah</h4>
        </div>
        <div class="card-body">
            
            {{-- Error Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/admin/mk/store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Kode Mata Kuliah</label>
                    <input type="text" name="kode_mk" class="form-control" placeholder="Contoh: MK005" value="{{ old('kode_mk') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk" class="form-control" placeholder="Contoh: Pemrograman Web Lanjut" value="{{ old('nama_mk') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">SKS</label>
                        <select name="sks" class="form-select" required>
                            <option value="">-- Pilih SKS --</option>
                            @for ($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}">{{ $i }} SKS</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Semester</label>
                        <select name="semester" class="form-select" required>
                            <option value="">-- Pilih Semester --</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ url('/admin/mk') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection