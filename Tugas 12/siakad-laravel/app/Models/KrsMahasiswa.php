<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KrsMahasiswa extends Model
{
    protected $table = 'krs_mahasiswas';

    protected $fillable = [
        'mahasiswa_id',
        'mata_kuliah_id',
        'tahun_ajaran',
        'nilai_huruf',
        'indeks_nilai',
        'status_krs',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }
}
