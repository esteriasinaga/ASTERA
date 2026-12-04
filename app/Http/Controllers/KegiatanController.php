<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KegiatanController extends Controller
{
    private const BIDANG = [
        'Pendidikan',
        'Kesehatan',
        'Lingkungan',
        'Pemberdayaan',
        'Tanggap bencana',
    ];

    /** Menampilkan seluruh kegiatan tanpa menyaring status atau kuota. */
    public function index()
    {
        $kegiatan = DB::table('kegiatan')->orderBy('tanggal')->orderBy('nama')->get();
        $terisi = $this->terisi();

        return view('kegiatan.index', [
            'kegiatan' => $kegiatan,
            'terisi' => $terisi,
            'total' => $kegiatan->count(),
        ]);
    }

    /** Hasil pencarian hanya ditampilkan setelah minimal satu filter dipilih/diisi. */
    public function cari(Request $request)
    {
        $filter = [
            'q' => trim((string) $request->query('q', '')),
            'bidang' => trim((string) $request->query('bidang', '')),
            'lokasi' => trim((string) $request->query('lokasi', '')),
            'status' => trim((string) $request->query('status', '')),
        ];

        $sudahMencari = collect($filter)->contains(fn ($value) => $value !== '');

        // Session: ingat filter terakhir supaya pengunjung bisa melanjutkan pencarian
        if ($sudahMencari) {
            $request->session()->put('pencarian_terakhir', array_filter($filter, fn ($v) => $v !== ''));
        }
        $pencarianTerakhir = $sudahMencari ? null : $request->session()->get('pencarian_terakhir');

        $terisi = $this->terisi();
        $hasil = collect();

        if ($sudahMencari) {
            $query = DB::table('kegiatan');

            if ($filter['q'] !== '') {
                $kata = $filter['q'];
                $query->where(function ($where) use ($kata) {
                    $where->where('nama', 'like', "%{$kata}%")
                        ->orWhere('deskripsi', 'like', "%{$kata}%")
                        ->orWhere('penyelenggara', 'like', "%{$kata}%");
                });
            }

            if ($filter['bidang'] !== '' && Schema::hasColumn('kegiatan', 'bidang')) {
                $query->where('bidang', $filter['bidang']);
            }

            if ($filter['lokasi'] !== '') {
                $query->where('lokasi', 'like', '%' . $filter['lokasi'] . '%');
            }

            if (in_array($filter['status'], ['dibuka', 'ditutup', 'selesai'], true)) {
                $query->where('status', $filter['status']);
            }

            $hasil = $query->orderBy('tanggal')->orderBy('nama')->get();

            if ($filter['status'] === 'penuh') {
                $hasil = $hasil->filter(fn ($item) =>
                    $item->status === 'dibuka'
                    && max(0, (int) $item->kuota - (int) ($terisi[$item->id] ?? 0)) === 0
                )->values();
            } elseif ($filter['status'] === 'dibuka') {
                // Pisahkan kegiatan yang masih menerima relawan dari yang kuotanya sudah penuh.
                $hasil = $hasil->filter(fn ($item) =>
                    max(0, (int) $item->kuota - (int) ($terisi[$item->id] ?? 0)) > 0
                )->values();
            }
        }

        return view('kegiatan.cari', [
            'kegiatan' => $hasil,
            'terisi' => $terisi,
            'filter' => $filter,
            'sudahMencari' => $sudahMencari,
            'pencarianTerakhir' => $pencarianTerakhir,
            'bidangList' => self::BIDANG,
        ]);
    }

    private function terisi(): array
    {
        if (! Schema::hasTable('pendaftaran') || ! Schema::hasColumn('pendaftaran', 'kegiatan_id')) {
            return [];
        }

        $query = DB::table('pendaftaran')
            ->select('kegiatan_id', DB::raw('COUNT(*) as total'))
            ->groupBy('kegiatan_id');

        if (Schema::hasColumn('pendaftaran', 'status')) {
            $query->where('status', 'diterima');
        }

        return $query->pluck('total', 'kegiatan_id')->all();
    }
}
