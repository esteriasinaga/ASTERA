<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->string('bidang', 50)->default('Lingkungan')->after('deskripsi')->index();
        });

        // Klasifikasikan data contoh/lama yang sudah dikenal dari nama kegiatannya.
        DB::table('kegiatan')->where('nama', 'like', '%Bersih Pantai%')->update(['bidang' => 'Lingkungan']);
        DB::table('kegiatan')->where('nama', 'like', '%Panti Asuhan%')->update(['bidang' => 'Pemberdayaan']);
    }

    public function down(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropIndex(['bidang']);
            $table->dropColumn('bidang');
        });
    }
};
