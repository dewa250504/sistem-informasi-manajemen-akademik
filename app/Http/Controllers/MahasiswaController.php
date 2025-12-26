<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Mahasiswa;
use App\Models\Krs; 

class MahasiswaController extends Controller
{
    // ==========================================
    // 1. DASHBOARD (LOGIKA TETAP - TIDAK DIUBAH)
    // ==========================================
    public function dashboard() {
        $nbi = Auth::user()->username;
        $data = Mahasiswa::where('nbi', $nbi)->first();

        $transkrip = Krs::with('matakuliah')
                        ->where('nbi', $nbi)
                        ->whereNotNull('nilai_huruf')
                        ->orderBy('semester_ditempuh', 'asc')
                        ->get()
                        ->groupBy('semester_ditempuh');

        $labels = []; 
        $dataIPK = []; 
        $totalSksKumulatif = 0;
        $totalBobotKumulatif = 0;

        foreach ($transkrip as $smt => $listKrs) {
            $sksSmt = 0;
            $bobotSmt = 0;

            foreach($listKrs as $krs) {
                if($krs->matakuliah) {
                    $sks = $krs->matakuliah->sks;
                    $bobot = $krs->bobot ?? 0;
                    $sksSmt += $sks;
                    $bobotSmt += ($sks * $bobot);
                }
            }
            $totalSksKumulatif += $sksSmt;
            $totalBobotKumulatif += $bobotSmt;
            $ipk = $totalSksKumulatif > 0 ? ($totalBobotKumulatif / $totalSksKumulatif) : 0;
            $labels[] = "Semester $smt";
            $dataIPK[] = round($ipk, 2);
        }

        return view('user.dashboard', compact('data', 'labels', 'dataIPK'));
    }

    // ==========================================
    // 2. KEMAJUAN (LOGIKA TETAP - TIDAK DIUBAH)
    // ==========================================
    public function kemajuan() {
        $nbi = Auth::user()->username;
        $semuaKrs = Krs::where('nbi', $nbi)->whereNotNull('nilai_huruf')->get();
        
        $nilaiCounts = [
            $semuaKrs->where('nilai_huruf', 'A')->count(),
            $semuaKrs->where('nilai_huruf', 'A-')->count(),
            $semuaKrs->where('nilai_huruf', 'B+')->count(),
            $semuaKrs->where('nilai_huruf', 'B')->count(),
            $semuaKrs->where('nilai_huruf', 'C')->count(),
            $semuaKrs->where('nilai_huruf', 'D')->count(),
            $semuaKrs->where('nilai_huruf', 'E')->count(),
        ];

        $perSemester = Krs::with('matakuliah')
                        ->where('nbi', $nbi)
                        ->whereNotNull('nilai_huruf')
                        ->orderBy('semester_ditempuh', 'asc')
                        ->get()
                        ->groupBy('semester_ditempuh');
        
        $ipsLabels = [];
        $ipsData = [];

        foreach ($perSemester as $smt => $list) {
            $sks = 0;
            $poin = 0;
            foreach($list as $item) {
                if($item->matakuliah) {
                    $sks += $item->matakuliah->sks;
                    $poin += ($item->matakuliah->sks * $item->bobot);
                }
            }
            $ips = $sks > 0 ? ($poin / $sks) : 0;
            $ipsLabels[] = "Smt $smt";
            $ipsData[] = round($ips, 2);
        }

        return view('user.kemajuan', compact('nilaiCounts', 'ipsLabels', 'ipsData'));
    }

    // ==========================================
    // 3. PROFIL (PERBAIKAN UTAMA)
    // ==========================================
    
    // Menampilkan Halaman Profil
    public function profil()
    {
        $user = Auth::user(); 
        // Ambil data detail dari tabel 'mahasiswas', bukan 'users'
        $mahasiswa = Mahasiswa::where('nbi', $user->username)->first();
        
        return view('user.profil', compact('user', 'mahasiswa'));
    }

    // Menampilkan Form Edit
    public function editProfil()
    {
        $user = Auth::user();
        $mahasiswa = Mahasiswa::where('nbi', $user->username)->first();

        // Pastikan nama file view sesuai dengan file Anda (profil_edit)
        return view('user.profil_edit', compact('user', 'mahasiswa'));
    }

    // Proses Simpan Data
    public function updateProfil(Request $request)
    {
        $nbi = Auth::user()->username;

        $request->validate([
            'email'    => 'required|email',
            'telepon'  => 'required',
            'alamat'   => 'required',
            'provinsi' => 'required',
            'kabupaten'=> 'required',
            'foto'     => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi foto
        ]);

        // Logic Upload Foto
        $nama_foto = null;
        // Jika ada foto baru diupload
        if($request->hasFile('foto')){
            $file = $request->file('foto');
            $nama_foto = time()."_".$file->getClientOriginalName();
            $file->move('uploads/mahasiswa', $nama_foto);
        }

        // Data yang akan disimpan/diupdate
        $dataToUpdate = [
            'email'         => $request->email,
            'telepon'       => $request->telepon,  // Sesuaikan nama kolom DB
            'alamat'        => $request->alamat,
            'provinsi'      => $request->provinsi,
            'kabupaten'     => $request->kabupaten,
            // Tambahkan field lain jika ada (tempat_lahir, dll)
        ];

        // Jika foto ada, masukkan ke array update. Jika tidak, jangan ditimpa null.
        if($nama_foto) {
            $dataToUpdate['foto'] = $nama_foto;
        }

        // Simpan ke tabel Mahasiswas
        Mahasiswa::updateOrCreate(
            ['nbi' => $nbi], // Cari berdasarkan NBI
            $dataToUpdate    // Data update
        );

        return redirect('/mahasiswa/profil')->with('success', 'Profil berhasil diperbarui!');
    }
}