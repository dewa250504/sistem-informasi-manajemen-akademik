<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    use HasFactory;

    protected $table = 'krs';

    // PERBAIKAN: Harus SAMA PERSIS dengan kolom di Database (Migration)
    protected $fillable = [
        'nbi', 
        'mata_kuliah_id',    // <--- WAJIB ADA UNDERSCORE (_)
        'semester_ditempuh', 
        'thn_ajaran',        // <--- Database pakai 'thn_ajaran', bukan 'tahun_ajaran'
        'kodedsn',           // Tambahkan ini (opsional)
        'nilai_angka',
        'nilai_huruf',      
        'bobot'              
    ];

    // Relasi ke Mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nbi', 'nbi');
    }

    // Relasi ke Matakuliah
    public function matakuliah()
    {
        // Parameter kedua adalah Foreign Key di tabel KRS (mata_kuliah_id)
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id', 'id');
    }
}