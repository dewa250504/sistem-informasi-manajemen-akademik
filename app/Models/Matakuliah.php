<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliahs'; 

    protected $fillable = [
        'kode_mk', 
        'nama_mk',  // <--- UBAH INI (dari nama_matakuliah ke nama_mk)
        'sks', 
        'semester'
    ];

    public function krs()
    {
        return $this->hasMany(Krs::class, 'matakuliah_id');
    }
}