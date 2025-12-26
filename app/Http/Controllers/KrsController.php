<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Matakuliah; // Pastikan Model ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class KrsController extends Controller
{
    public function index()
    {
        $userNbi = Auth::user()->username; 

        // Load relasi 'matakuliah' agar bisa tampil nama MK di view
        $krs = Krs::with('matakuliah')
                  ->where('nbi', $userNbi) 
                  ->get();

        return view('user.krs_index', compact('krs'));
    }

    public function create()
    {
        $matakuliah = Matakuliah::all();
        return view('user.krs_create', compact('matakuliah'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input Form (Name di HTML)
        $request->validate([
            'matakuliah_id' => 'required', // Name di <select>
            'semester'      => 'required', // Name di <input>
        ]);

        $userNbi = Auth::user()->username;

        // 2. Cek Duplikasi
        // Pastikan kolom DB 'mata_kuliah_id' (ada underscore)
        $cek = Krs::where('nbi', $userNbi)
                  ->where('mata_kuliah_id', $request->matakuliah_id)
                  ->exists();

        if ($cek) {
            return back()->with('error', 'Mata kuliah ini sudah Anda ambil!');
        }

        // 3. Simpan ke Database
        Krs::create([
            'nbi'               => $userNbi,
            
            // Kiri: Kolom DB (pake _), Kanan: Input Form (tanpa _)
            'mata_kuliah_id'    => $request->matakuliah_id, 
            
            'semester_ditempuh' => $request->semester, 
            
            // Default Tahun Ajaran (Bisa hardcode atau ambil input)
            'thn_ajaran'        => '2025/2026', 
            
            'kodedsn'           => '-', // Default strip dulu
            'nilai_huruf'       => null,
            'bobot'             => null
        ]);

        return redirect('/mahasiswa/krs')->with('success', 'Berhasil mengambil KRS');
    }

    public function destroy($id)
    {
        $krs = Krs::findOrFail($id);
        
        // Validasi keamanan
        if ($krs->nbi != Auth::user()->username) {
            abort(403, 'Akses Ditolak');
        }

        $krs->delete();
        return back()->with('success', 'Mata kuliah dihapus dari KRS');
    }

    // ==========================================
    // 1. EXPORT PDF
    // ==========================================
    public function exportPdf()
    {
        $userNbi = Auth::user()->username; 
        $userNama = Auth::user()->name;

        // Ambil data KRS lengkap dengan relasi matakuliah
        $krs = Krs::with('matakuliah')
                  ->where('nbi', $userNbi)
                  ->orderBy('semester_ditempuh', 'asc')
                  ->get();

        // Hitung Total SKS
        $totalSks = $krs->sum(function($item) {
            return $item->matakuliah->sks ?? 0;
        });

        // Load view khusus PDF
        $pdf = Pdf::loadView('user.krs_pdf', compact('krs', 'userNbi', 'userNama', 'totalSks'));
        
        // Download file
        return $pdf->download('KRS_'.$userNbi.'.pdf');
    }

    // ==========================================
    // 2. EXPORT EXCEL
    // ==========================================
    public function exportExcel()
    {
        $userNbi = Auth::user()->username;
        $krs = Krs::with('matakuliah')
                  ->where('nbi', $userNbi)
                  ->orderBy('semester_ditempuh', 'asc')
                  ->get();

        // Header agar browser membaca ini sebagai file Excel
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=KRS_{$userNbi}.xls");

        // Buat HTML Table sederhana (Excel otomatis bisa membacanya)
        echo "<h3>KARTU RENCANA STUDI (KRS)</h3>";
        echo "<p><b>NBI:</b> {$userNbi}</p>";
        echo "<table border='1'>";
        echo "<thead>
                <tr style='background-color: #f2f2f2;'>
                    <th>No</th>
                    <th>Semester</th>
                    <th>Kode MK</th>
                    <th>Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Nilai</th>
                </tr>
              </thead>";
        echo "<tbody>";

        $totalSks = 0;
        foreach ($krs as $index => $item) {
            $sks = $item->matakuliah->sks ?? 0;
            $totalSks += $sks;
            $namaMk = $item->matakuliah->nama_mk ?? 'Data MK Hilang'; // Sesuaikan nama kolom di DB Matakuliah
            $kodeMk = $item->matakuliah->kode_mk ?? '-';
            $nilai = $item->nilai_huruf ?? '-';
            
            echo "<tr>
                    <td>" . ($index + 1) . "</td>
                    <td>{$item->semester_ditempuh}</td>
                    <td>{$kodeMk}</td>
                    <td>{$namaMk}</td>
                    <td>{$sks}</td>
                    <td>{$nilai}</td>
                  </tr>";
        }

        echo "<tr>
                <td colspan='4' align='right'><strong>Total SKS Diambil</strong></td>
                <td><strong>{$totalSks}</strong></td>
                <td></td>
              </tr>";
        echo "</tbody>";
        echo "</table>";
        exit;
    }

}