<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Models\User;
use App\Models\Krs;
use App\Models\Dosen; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller {
    
    // DASHBOARD
    public function dashboard(Request $request) {
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahMatkul = Matakuliah::count();
        $mahasiswa = Mahasiswa::latest()->paginate(10); 
        return view('admin.dashboard', compact('jumlahMahasiswa', 'jumlahMatkul', 'mahasiswa'));
    }

    // === MANAJEMEN MAHASISWA ===
    public function mahasiswaIndex(Request $request) {
        $perPage = $request->get('per_page', 10);
        $query = Mahasiswa::query();
        if ($request->has('search')) {
            $s = $request->search;
            $query->where('nbi', 'like', "%$s%")->orWhere('nama', 'like', "%$s%");
        }
        $mahasiswa = $query->paginate($perPage);
        return view('admin.mahasiswa_index', compact('mahasiswa', 'perPage'));
    }

    public function create() { return view('admin.mahasiswa_create'); }

    public function store(Request $request) {
        $request->validate([
            'nbi'   => 'required|unique:mahasiswas,nbi|unique:users,username',
            'nama'  => 'required',
            'email' => 'required|email|unique:users,email',
            'foto'  => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        DB::beginTransaction();
        try {
            User::create([
                'name' => $request->nama, 'username' => $request->nbi, 
                'email' => $request->email, 'password' => Hash::make('123456'), 'role' => 'mahasiswa'
            ]);

            $filename = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/foto_mhs', $filename); 
            }

            Mahasiswa::create([
                'nbi' => $request->nbi, 'nama' => $request->nama, 'email' => $request->email,
                'jurusan' => $request->jurusan, 'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir, 'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat, 'provinsi' => $request->provinsi,
                'kabupaten' => $request->kabupaten, 'kodepos' => $request->kodepos,
                'telepon' => $request->telepon, 'tahun_masuk' => $request->tahun_masuk,
                'nama_ayah' => $request->nama_ayah, 'nama_ibu' => $request->nama_ibu,
                'agama' => $request->agama, 'foto' => $filename
            ]);

            DB::commit();
            return redirect('/admin/mahasiswa')->with('success', 'Berhasil! Data Mahasiswa Disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($nbi) {
        $mhs = Mahasiswa::where('nbi', $nbi)->firstOrFail();
        return view('admin.mahasiswa_edit', compact('mhs'));
    }

    public function update(Request $request, $nbi) {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255', 'email' => 'required|email|max:255',
            'jurusan' => 'required|string', 'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Tambahkan validasi lain sesuai kebutuhan (alamat, dll)
        ]);

        DB::beginTransaction();
        try {
            $mhs = Mahasiswa::where('nbi', $nbi)->firstOrFail();
            $user = User::where('username', $nbi)->first();
            if($user) { $user->name = $request->nama; $user->email = $request->email; $user->save(); }

            if ($request->hasFile('foto')) {
                if ($mhs->foto && Storage::exists('public/foto_mhs/' . $mhs->foto)) {
                    Storage::delete('public/foto_mhs/' . $mhs->foto);
                }
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/foto_mhs', $filename);
                $validatedData['foto'] = $filename;
            } else { unset($validatedData['foto']); }

            $mhs->update($validatedData);
            DB::commit();
            return redirect('/admin/mahasiswa')->with('success', 'Data Mahasiswa berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($nbi) {
        DB::transaction(function () use ($nbi) {
            $mhs = Mahasiswa::where('nbi', $nbi)->firstOrFail();
            if ($mhs->foto && Storage::exists('public/foto_mhs/' . $mhs->foto)) {
                Storage::delete('public/foto_mhs/' . $mhs->foto);
            }
            $mhs->delete();
            User::where('username', $nbi)->delete();
        });
        return redirect('/admin/mahasiswa')->with('success', 'Data Mahasiswa dihapus!');
    }

    // === MANAJEMEN DOSEN ===
    public function dosenIndex() {
        $dosens = Dosen::latest()->get(); 
        return view('admin.dosen', compact('dosens'));
    }
    public function dosenCreate() { return view('admin.dosen_create'); }
    
    public function dosenStore(Request $request) {
        $request->validate([
            'kodedsn' => 'required|unique:dosens,kodedsn', 'namadsn' => 'required',
            'prodi' => 'required', 'fakultas' => 'required', 'alamat' => 'required',
        ]);
        Dosen::create($request->all());
        return redirect('/admin/dosen')->with('success', 'Data Dosen Berhasil Ditambahkan!');
    }
    
    public function dosenDestroy($kodedsn) {
        Dosen::where('kodedsn', $kodedsn)->delete();
        return back()->with('success', 'Data Dosen Berhasil Dihapus!');
    }

    // === MANAJEMEN MATA KULIAH (LENGKAP) ===
    public function mataKuliahIndex() { 
        $matakuliah = Matakuliah::all(); 
        return view('admin.matakuliah', compact('matakuliah')); 
    }

    public function mataKuliahCreate() {
        return view('admin.matakuliah_create');
    }

    public function mataKuliahStore(Request $request) {
        $request->validate([
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk',
            'nama_mk' => 'required', // Pastikan form input name="nama_mk"
            'sks'     => 'required|numeric|min:1|max:6',
            'semester'=> 'required|numeric|min:1|max:8',
        ]);

        Matakuliah::create([
            'kode_mk' => $request->kode_mk,
            'nama_mk' => $request->nama_mk,
            'sks'     => $request->sks,
            'semester'=> $request->semester
        ]);

        return redirect('/admin/mk')->with('success', 'Mata Kuliah Berhasil Ditambahkan!');
    }

    public function mataKuliahDestroy($id) {
        Matakuliah::findOrFail($id)->delete();
        return back()->with('success', 'Mata Kuliah Berhasil Dihapus!');
    }

    // === MANAJEMEN NILAI ===
    public function halamanInputNilai($nbi) {
        $mhs = Mahasiswa::where('nbi', $nbi)->firstOrFail();
        $krs = Krs::with('matakuliah')->where('nbi', $nbi)->orderBy('semester_ditempuh', 'asc')->get();
        return view('admin.nilai_input', compact('mhs', 'krs'));
    }

    public function updateNilai(Request $request) {
        $request->validate(['krs_id' => 'required', 'nilai_huruf' => 'required']);
        $krs = Krs::findOrFail($request->krs_id);
        
        $bobot = 0;
        switch ($request->nilai_huruf) {
            case 'A': $bobot = 4.00; break; case 'A-': $bobot = 3.75; break;
            case 'B+': $bobot = 3.50; break; case 'B': $bobot = 3.00; break;
            case 'B-': $bobot = 2.75; break; case 'C+': $bobot = 2.50; break;
            case 'C': $bobot = 2.00; break; case 'D': $bobot = 1.00; break;
            default: $bobot = 0.00;
        }
        $krs->update(['nilai_huruf' => $request->nilai_huruf, 'bobot' => $bobot]);
        return back()->with('success', 'Nilai berhasil diupdate!');
    }

    // === EXPORT ===
    public function exportPdf() {
        $data = Mahasiswa::all();
        $pdf = Pdf::loadView('admin.pdf_mahasiswa', compact('data'));
        return $pdf->download('laporan_mahasiswa.pdf');
    }
    public function exportExcel() {
        $data = Mahasiswa::all();
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Data_Mahasiswa.xls");
        echo "<table border='1'><tr><th>NBI</th><th>Nama</th><th>Jurusan</th><th>Alamat</th></tr>";
        foreach ($data as $m) { echo "<tr><td>{$m->nbi}</td><td>{$m->nama}</td><td>{$m->jurusan}</td><td>{$m->alamat}</td></tr>"; }
        echo "</table>"; exit;
    }
}