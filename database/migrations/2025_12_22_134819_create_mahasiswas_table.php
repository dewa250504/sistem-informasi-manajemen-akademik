<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            // Kolom Utama
            $table->string('nbi')->primary(); // NBI sebagai Primary Key
            $table->string('nama');
            $table->string('jurusan');
            $table->string('foto')->nullable();
            
            // Kolom Tambahan (Lengkap 16 Data)
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->text('alamat')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('kodepos')->nullable();
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->string('tahun_masuk')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('agama')->nullable();

            // Relasi (Opsional, jika ada user_id)
            // $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mahasiswas');
    }
};