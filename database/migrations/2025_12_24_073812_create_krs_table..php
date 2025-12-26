<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            
            // Identitas Mahasiswa
            $table->string('nbi'); 
            
            // Relasi ke Tabel Mata Kuliah (Menggantikan kodemk & sks agar tidak duplikat data)
            $table->foreignId('mata_kuliah_id')
                  ->constrained('mata_kuliahs')
                  ->onDelete('cascade');

            // Data Dosen (Opsional, jika belum ada tabel dosen, pakai string dulu)
            $table->string('kodedsn')->nullable(); 

            // Periode Pengambilan
            $table->string('thn_ajaran'); // Contoh: "2024/2025"
            $table->integer('semester_ditempuh'); // Semester mahasiswa saat mengambil MK ini

            // Penilaian (Semua nullable karena saat KRS baru diambil, nilai belum ada)
            $table->integer('nilai_angka')->nullable(); // 0-100
            $table->string('nilai_huruf')->nullable();  // A, B+, B, C, dst
            $table->decimal('bobot', 3, 2)->nullable(); // 4.00, 3.50, dst
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krs');
    }
};