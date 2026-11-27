<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Akun admin disediakan sistem (relawan membuat akun lewat registrasi).
        // Memakai DB::table agar kolom "role" terisi tanpa perlu masuk $fillable.
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@astera.test'],
            [
                'name'       => 'Admin ASTERA',
                'phone'      => '081200000001',
                'password'   => Hash::make('password'), // GANTI untuk penggunaan nyata
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // Data contoh kegiatan (opsional, boleh dihapus)
        if (DB::table('kegiatan')->count() === 0) {
            DB::table('kegiatan')->insert([
                [
                    'nama'          => 'Bersih Pantai Papuma',
                    'deskripsi'     => 'Aksi memungut sampah dan menanam cemara udang bersama warga sekitar pantai.',
                    'tanggal'       => '2026-12-06',
                    'lokasi'        => 'Pantai Papuma, Jember',
                    'kuota'         => 30,
                    'penyelenggara' => 'Komunitas Jember Hijau',
                    'status'        => 'dibuka',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'nama'          => 'Kerja Bakti Panti Asuhan',
                    'deskripsi'     => 'Membersihkan dan mengecat ulang halaman serta ruang belajar panti asuhan.',
                    'tanggal'       => '2026-11-08',
                    'lokasi'        => 'Panti Asuhan Harapan, Jember',
                    'kuota'         => 15,
                    'penyelenggara' => 'Himpunan Mahasiswa Peduli',
                    'status'        => 'selesai',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ]);
        }
    }
}
