<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $adaPendaftaran = Schema::hasTable('pendaftaran');

        $stat = [
            'relawan'     => DB::table('users')->where('role', 'relawan')->count(),
            'kegiatan'    => DB::table('kegiatan')->count(),
            'dibuka'      => DB::table('kegiatan')->where('status', 'dibuka')->count(),
            'pendaftaran' => $adaPendaftaran ? DB::table('pendaftaran')->count() : 0,
        ];

        $terdekat = DB::table('kegiatan')
            ->where('status', 'dibuka')
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->limit(5)
            ->get();

        $relawanBaru = DB::table('users')
            ->where('role', 'relawan')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['name', 'email', 'created_at']);

        // Jumlah pendaftar yang sudah diterima per kegiatan
        $terisi = [];
        if ($adaPendaftaran && Schema::hasColumn('pendaftaran', 'kegiatan_id')) {
            $hitung = DB::table('pendaftaran')
                ->select('kegiatan_id', DB::raw('COUNT(*) as total'))
                ->groupBy('kegiatan_id');

            if (Schema::hasColumn('pendaftaran', 'status')) {
                $hitung->where('status', 'diterima');
            }

            $terisi = $hitung->pluck('total', 'kegiatan_id')->all();
        }

        return view('admin.dashboard', compact('stat', 'terdekat', 'relawanBaru', 'terisi'));
    }
}
