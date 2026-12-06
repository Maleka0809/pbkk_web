@extends('layouts.app')

@section('title', 'Profil & KRS Mahasiswa — SIAKAD Laravel 12')
@section('page_heading', 'Profil Akademik & Kartu Rencana Studi (KRS)')
@section('page_subtitle', 'Relasi Eloquent BelongsTo Program Studi dan Many-to-Many Mata Kuliah')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-panel p-4">
            <div class="text-center mb-3">
                @if ($mahasiswa->foto_profil)
                    <img src="{{ asset('uploads/mahasiswa/' . $mahasiswa->foto_profil) }}" width="84" height="84" class="rounded-circle object-fit-cover border mb-2" alt="Foto">
                @else
                    <div class="avatar-circle mx-auto mb-2" style="width: 72px; height: 72px; font-size: 1.4rem;">
                        {{ strtoupper(substr($mahasiswa->nama_lengkap, 0, 2)) }}
                    </div>
                @endif
                <h5 class="fw-bold mb-1">{{ $mahasiswa->nama_lengkap }}</h5>
                <div class="font-monospace fw-bold text-danger">{{ $mahasiswa->nrp }}</div>
                <span class="badge bg-success mt-2">{{ $mahasiswa->status_akademik }}</span>
            </div>

            <div class="p-3 rounded-3 bg-light border text-center mb-3">
                <div class="small text-muted">Indeks Prestasi Kumulatif (IPK)</div>
                <div class="fs-2 fw-bold text-primary">{{ number_format((float)$mahasiswa->ipk, 2) }}</div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $mahasiswa->predikat_ipk }}</span>
            </div>

            <div class="small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Program Studi</span>
                    <strong class="text-end">{{ $mahasiswa->programStudi->nama_prodi ?? '-' }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Angkatan / Semester</span>
                    <strong>{{ $mahasiswa->angkatan }} / Sem {{ $mahasiswa->semester }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Email</span>
                    <span>{{ $mahasiswa->email }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Telepon</span>
                    <span>{{ $mahasiswa->telepon ?? '-' }}</span>
                </div>
                <div class="py-2">
                    <span class="text-muted d-block mb-1">Alamat</span>
                    <span>{{ $mahasiswa->alamat ?? '-' }}</span>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3 pt-3 border-top">
                <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-laravel btn-sm w-100"><i class="bi bi-pencil-square me-1"></i>Edit Biodata</a>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary btn-sm w-100">Daftar</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-panel p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="fw-bold mb-0">Kartu Rencana Studi (KRS) — Semester 2026/2027 Gasal</h6>
                    <small class="text-muted">Total Beban Studi Diambil: <strong>{{ $totalSks }} SKS</strong></small>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Tervalidasi Dosen Wali</span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah & Dosen</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Nilai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswa->krsItems as $krs)
                            <tr>
                                <td class="fw-bold font-monospace text-danger">{{ $krs->mataKuliah->kode_mk ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $krs->mataKuliah->nama_mk ?? '-' }}</div>
                                    <div class="text-muted" style="font-size:11.5px;">{{ $krs->mataKuliah->dosen_pengampu ?? '-' }} ({{ $krs->mataKuliah->ruangan ?? '-' }})</div>
                                </td>
                                <td class="text-center fw-bold">{{ $krs->mataKuliah->sks ?? 0 }}</td>
                                <td class="text-center">
                                    @if ($krs->nilai_huruf)
                                        <span class="badge bg-primary">{{ $krs->nilai_huruf }} ({{ number_format((float)$krs->indeks_nilai, 2) }})</span>
                                    @else
                                        <span class="text-muted">Sedang Berjalan</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-success-subtle text-success">{{ $krs->status_krs }}</span></td>
                                <td>
                                    <form action="{{ route('mahasiswa.krs.destroy', [$mahasiswa, $krs]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Drop</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-3 text-muted">Belum ada mata kuliah yang diambil pada semester ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-panel p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle-fill text-danger me-1"></i>Ambil Mata Kuliah Baru ke KRS</h6>
            <form action="{{ route('mahasiswa.krs.store', $mahasiswa) }}" method="POST" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-7">
                    <label class="form-label small fw-semibold mb-1">Pilih Mata Kuliah Tersedia</label>
                    <select name="mata_kuliah_id" class="form-select form-select-sm" required>
                        @foreach ($availableMks as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->kode_mk }} — {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Nilai (Opsional)</label>
                    <select name="nilai_huruf" class="form-select form-select-sm">
                        <option value="">-- Sedang Diambil --</option>
                        @foreach (['A', 'AB', 'B', 'BC', 'C', 'D', 'E'] as $nh)
                            <option value="{{ $nh }}">Nilai {{ $nh }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-laravel btn-sm w-100">Tambah KRS</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
