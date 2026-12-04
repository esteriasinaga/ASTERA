<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KegiatanController extends Controller
{
    // Daftar semua kegiatan (KF-06)
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $query = DB::table('kegiatan');

        if ($cari !== '') {
            $query->where(function ($w) use ($cari) {
                $w->where('nama', 'like', '%' . $cari . '%')
                  ->orWhere('lokasi', 'like', '%' . $cari . '%')
                  ->orWhere('penyelenggara', 'like', '%' . $cari . '%');
            });
        }
        if (in_array($status, ['dibuka', 'ditutup', 'selesai'], true)) {
            $query->where('status', $status);
        }

        $kegiatan = $query->orderByDesc('tanggal')->get();

        return view('admin.index', [
            'kegiatan' => $kegiatan,
            'terisi'   => $this->terisi(),
            'filter'   => ['q' => $cari, 'status' => $status],
        ]);
    }

    public function create()
    {
        return view('admin.form', ['kegiatan' => null]);
    }

    // Tambah kegiatan (KF-06)
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('kegiatan')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.kegiatan.index')->with('status', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.form', ['kegiatan' => $this->cari($id)]);
    }

    // Ubah kegiatan (KF-07)
    public function update(Request $request, $id)
    {
        $kegiatan = $this->cari($id);
        $data = $this->validasi($request);

        $sudahDiterima = (int) ($this->terisi()[$kegiatan->id] ?? 0);
        if ($data['kuota'] < $sudahDiterima) {
            return back()->withInput()->withErrors([
                'kuota' => "Kuota tidak boleh di bawah jumlah pendaftar yang sudah diterima ($sudahDiterima).",
            ]);
        }

        DB::table('kegiatan')->where('id', $kegiatan->id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.kegiatan.index')->with('status', 'Kegiatan berhasil diperbarui.');
    }

    // Hapus kegiatan (KF-08)
    public function destroy($id)
    {
        $kegiatan = $this->cari($id);

        if (Schema::hasTable('pendaftaran') && Schema::hasColumn('pendaftaran', 'kegiatan_id')
            && DB::table('pendaftaran')->where('kegiatan_id', $kegiatan->id)->exists()) {
            return redirect()->route('admin.kegiatan.index')->with(
                'error',
                'Kegiatan ini sudah memiliki pendaftar, jadi tidak bisa dihapus. Ubah statusnya menjadi "selesai" atau "ditutup".'
            );
        }

        DB::table('kegiatan')->where('id', $kegiatan->id)->delete();

        return redirect()->route('admin.kegiatan.index')->with('status', 'Kegiatan berhasil dihapus.');
    }

    private function cari($id)
    {
        $kegiatan = DB::table('kegiatan')->where('id', $id)->first();
        abort_if(! $kegiatan, 404);

        return $kegiatan;
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama'          => ['required', 'string', 'max:150'],
            'deskripsi'     => ['required', 'string'],
            'bidang'        => ['required', 'in:Pendidikan,Kesehatan,Lingkungan,Pemberdayaan,Tanggap bencana'],
            'tanggal'       => ['required', 'date'],
            'lokasi'        => ['required', 'string', 'max:200'],
            'kuota'         => ['required', 'integer', 'min:1', 'max:100000'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'status'        => ['required', 'in:dibuka,ditutup,selesai'],
        ], [
            'required'    => ':attribute wajib diisi.',
            'max.string'  => ':attribute maksimal :max karakter.',
            'integer'     => ':attribute harus berupa angka bulat.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'date'        => ':attribute tidak valid.',
            'in'          => ':attribute tidak valid.',
        ], [
            'nama'          => 'Nama kegiatan',
            'deskripsi'     => 'Deskripsi',
            'bidang'        => 'Bidang kegiatan',
            'tanggal'       => 'Tanggal',
            'lokasi'        => 'Lokasi',
            'kuota'         => 'Kuota',
            'penyelenggara' => 'Penyelenggara',
            'status'        => 'Status',
        ]);
    }

    // Jumlah pendaftar yang sudah diterima per kegiatan
    private function terisi(): array
    {
        if (! Schema::hasTable('pendaftaran') || ! Schema::hasColumn('pendaftaran', 'kegiatan_id')) {
            return [];
        }

        $hitung = DB::table('pendaftaran')
            ->select('kegiatan_id', DB::raw('COUNT(*) as total'))
            ->groupBy('kegiatan_id');

        if (Schema::hasColumn('pendaftaran', 'status')) {
            $hitung->where('status', 'diterima');
        }

        return $hitung->pluck('total', 'kegiatan_id')->all();
    }
}
