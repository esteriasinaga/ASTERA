<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ID unik akun Google (null untuk akun yang daftar manual)
            $table->string('google_id')->nullable()->unique()->after('email');

            // Akun Google tidak punya kata sandi lokal dan nomor telepon dari Google
            $table->string('password')->nullable()->change();
            $table->string('phone', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn('google_id');
            // Catatan: password dan phone sengaja tidak dikembalikan ke NOT NULL
            // karena bisa gagal jika sudah ada akun Google yang bernilai null.
        });
    }
};
