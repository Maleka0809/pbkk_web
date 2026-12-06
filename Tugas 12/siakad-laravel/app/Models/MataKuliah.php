<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliahs';

    protected $fillable = [
        'program_studi_id',
        'kode_mk',
        'nama_mk',
        'sks',
        'semester_rekomendasi',
        'dosen_pengampu',
        'ruangan',
        'kuota',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function mahasiswas(): BelongsToMany
    {
        return $this->belongsToMany(Mahasiswa::class, 'krs_mahasiswas', 'mata_kuliah_id', 'mahasiswa_id')
            ->withPivot(['id', 'tahun_ajaran', 'nilai_huruf', 'indeks_nilai', 'status_krs'])
            ->withTimestamps();
    }
}
