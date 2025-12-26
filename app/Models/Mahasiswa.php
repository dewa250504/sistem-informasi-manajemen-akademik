<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model {
    use HasFactory;

    protected $table = 'mahasiswas';
    protected $primaryKey = 'nbi';
    
    public $incrementing = false; 
    protected $keyType = 'string'; 

    // DAFTAR KOLOM YANG BOLEH DIISI (WAJIB LENGKAP)
    protected $fillable = [
        'nbi',
        'nama',            // <--- INI YANG TADI HILANG (PENYEBAB ERROR UTAMA)
        'email',
        'jurusan',
        'foto',
        
        // Data Pribadi
        'telepon',         
        'alamat',
        'provinsi',      
        'kabupaten',    
        'kodepos',         // Tambahkan ini
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        
        // Data Tambahan
        'tahun_masuk',     // Tambahkan ini
        'nama_ayah',       // Tambahkan ini
        'nama_ibu',        // Tambahkan ini
    ];
}