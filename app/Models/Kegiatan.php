<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = [
        'nama', 'deskripsi', 'bidang', 'tanggal', 'lokasi', 'kuota', 'penyelenggara', 'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }
}
