<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('dosens', function (Blueprint $table) {
            $table->string('kodedsn')->primary();
            $table->string('namadsn');
            $table->string('alamat');
            $table->string('prodi');
            $table->string('fakultas');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('dosens');
    }
};