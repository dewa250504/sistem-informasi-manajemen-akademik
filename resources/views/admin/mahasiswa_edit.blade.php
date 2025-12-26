@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Data Mahasiswa Lengkap</h4>
                </div>
                <div class="card-body">
                    <form action="{{ url('/admin/mahasiswa/update/'.$mhs->nbi) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- === BAGIAN 1: DATA UTAMA === --}}
                        <h5 class="text-primary border-bottom pb-2 mb-3">Data Akun & Akademik</h5>
                        
                        <div class="mb-3">
                            <label class="fw-bold">NBI (Tidak bisa diubah)</label>
                            <input type="text" class="form-control bg-light" value="{{ $mhs->nbi }}" disabled readonly>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $mhs->nama) }}">
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $mhs->email) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan', $mhs->jurusan) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Tahun Masuk</label>
                                <input type="number" name="tahun_masuk" class="form-control" value="{{ old('tahun_masuk', $mhs->tahun_masuk) }}">
                            </div>
                        </div>

                        {{-- === BAGIAN 2: DATA PRIBADI === --}}
                        <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">Data Pribadi</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $mhs->tempat_lahir) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $mhs->tanggal_lahir) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin', $mhs->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $mhs->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Agama</label>
                                <select name="agama" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agm)
                                        <option value="{{ $agm }}" {{ old('agama', $mhs->agama) == $agm ? 'selected' : '' }}>{{ $agm }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- === BAGIAN 3: ALAMAT & KONTAK === --}}
                        <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">Alamat & Kontak</h5>

                        <div class="mb-3">
                            <label class="fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $mhs->alamat) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Provinsi</label>
                                <input type="text" name="provinsi" class="form-control" value="{{ old('provinsi', $mhs->provinsi) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Kabupaten/Kota</label>
                                <input type="text" name="kabupaten" class="form-control" value="{{ old('kabupaten', $mhs->kabupaten) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Kode Pos</label>
                                <input type="text" name="kodepos" class="form-control" value="{{ old('kodepos', $mhs->kodepos) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">No. Telepon / HP</label>
                                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $mhs->telepon) }}">
                            </div>
                        </div>

                        {{-- === BAGIAN 4: DATA ORANG TUA === --}}
                        <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">Data Orang Tua</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Nama Ayah</label>
                                <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $mhs->nama_ayah) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Nama Ibu</label>
                                <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $mhs->nama_ibu) }}">
                            </div>
                        </div>

                        {{-- === BAGIAN 5: FOTO === --}}
                        <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">Foto Profil</h5>

                        <div class="row align-items-center">
                            <div class="col-md-2">
                                @if($mhs->foto)
                                    <img src="{{ asset('storage/foto_mhs/' . $mhs->foto) }}" class="img-thumbnail w-100" alt="Foto">
                                @else
                                    <div class="bg-light text-center p-3 border">No Foto</div>
                                @endif
                            </div>
                            <div class="col-md-10">
                                <label class="fw-bold">Ganti Foto</label>
                                <input type="file" name="foto" class="form-control">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                            </div>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ url('/admin/mahasiswa') }}" class="btn btn-secondary me-2">Kembali</a>
                            <button type="submit" class="btn btn-success px-4">Simpan Perubahan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection