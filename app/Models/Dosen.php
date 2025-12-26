<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosens';

    // Karena Primary Key Anda adalah 'kodedsn' (String), bukan 'id' (Integer)
    protected $primaryKey = 'kodedsn';
    public $incrementing = false;     // Matikan auto-increment
    protected $keyType = 'string';    // Beritahu bahwa PK berupa string

    protected $fillable = [
        'kodedsn',
        'namadsn',
        'alamat',
        'prodi',
        'fakultas'
    ];
}