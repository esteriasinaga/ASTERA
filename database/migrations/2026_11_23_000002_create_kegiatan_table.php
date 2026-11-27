<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->text('deskripsi');
            $table->date('tanggal');
            $table->string('lokasi', 200);
            $table->unsignedInteger('kuota');
            $table->string('penyelenggara', 150);
            $table->enum('status', ['dibuka', 'ditutup', 'selesai'])->default('dibuka')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
