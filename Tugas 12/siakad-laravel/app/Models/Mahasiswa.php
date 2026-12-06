<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mahasiswa extends Model
{
    use SoftDeletes;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'program_studi_id',
        'nrp',
        'nama_lengkap',
        'email',
        'jenis_kelamin',
        'angkatan',
        'semester',
        'ipk',
        'status_akademik',
        'telepon',
        'alamat',
        'foto_profil',
    ];

    protected $casts = [
        'angkatan' => 'integer',
        'semester' => 'integer',
        'ipk'      => 'decimal:2',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function krsItems(): HasMany
    {
        return $this->hasMany(KrsMahasiswa::class, 'mahasiswa_id');
    }

    public function mataKuliahs(): BelongsToMany
    {
        return $this->belongsToMany(MataKuliah::class, 'krs_mahasiswas', 'mahasiswa_id', 'mata_kuliah_id')
            ->withPivot(['id', 'tahun_ajaran', 'nilai_huruf', 'indeks_nilai', 'status_krs'])
            ->withTimestamps();
    }

    /**
     * Eloquent Local Scope untuk Pencarian & Multi-Filter Dinamis
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $query->when($filters['q'] ?? null, function (Builder $q, string $keyword) {
            $kw = trim($keyword);
            $q->where(function (Builder $sub) use ($kw) {
                $sub->where('nrp', 'like', "%{$kw}%")
                    ->orWhere('nama_lengkap', 'like', "%{$kw}%")
                    ->orWhere('email', 'like', "%{$kw}%");
            });
        });

        $query->when($filters['prodi'] ?? null, fn(Builder $q, $prodiId) => $q->where('program_studi_id', $prodiId));
        $query->when($filters['status'] ?? null, fn(Builder $q, $status) => $q->where('status_akademik', $status));
        $query->when($filters['angkatan'] ?? null, fn(Builder $q, $angkatan) => $q->where('angkatan', $angkatan));

        $sort = $filters['sort'] ?? 'nrp_asc';
        return match ($sort) {
            'ipk_desc' => $query->orderByDesc('ipk'),
            'ipk_asc'  => $query->orderBy('ipk'),
            'nama_asc' => $query->orderBy('nama_lengkap'),
            'terbaru'  => $query->orderByDesc('id'),
            default    => $query->orderBy('nrp'),
        };
    }

    public function getPredikatIpkAttribute(): string
    {
        $val = (float) $this->ipk;
        if ($val >= 3.51) return 'Dengan Pujian (Cumlaude)';
        if ($val >= 3.01) return 'Sangat Memuaskan';
        if ($val >= 2.76) return 'Memuaskan';
        return 'Cukup';
    }
}
