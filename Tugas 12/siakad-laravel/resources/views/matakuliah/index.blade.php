@extends('layouts.app')

@section('title', 'Master Mata Kuliah & SKS — SIAKAD Laravel 12')
@section('page_heading', 'Manajemen Kurikulum Mata Kuliah & SKS')
@section('page_subtitle', 'Pengelolaan mata kuliah, dosen pengampu, beban SKS, dan rekap peserta KRS')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-panel p-4">
            <form action="{{ route('matakuliah.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-sm-6">
                    <input type="text" name="q" value="{{ $keyword ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode MK, nama mata kuliah, atau dosen...">
                </div>
                <div class="col-sm-4">
                    <select name="prodi" class="form-select form-select-sm">
                        <option value="">Semua Prodi</option>
                        @foreach ($prodis as $p)
                            <option value="{{ $p->id }}" @selected(($prodiId ?? '') == $p->id)>{{ $p->kode_prodi }} — {{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-2">
                    <button class="btn btn-laravel btn-sm w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode MK</th>
                            <th>Mata Kuliah & Dosen Pengampu</th>
                            <th>Prodi</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Peserta KRS</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mataKuliahs as $mk)
                            <tr>
                                <td class="fw-bold font-monospace text-danger">{{ $mk->kode_mk }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $mk->nama_mk }}</div>
                                    <div class="text-muted" style="font-size:11.5px;">{{ $mk->dosen_pengampu }} &bull; Ruang {{ $mk->ruangan }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $mk->programStudi->kode_prodi ?? '-' }}</span></td>
                                <td class="text-center fw-bold">{{ $mk->sks }}</td>
                                <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $mk->mahasiswas_count }} / {{ $mk->kuota }}</span></td>
                                <td>
                                    <form action="{{ route('matakuliah.destroy', $mk) }}" method="POST" onsubmit="return confirm('Hapus mata kuliah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-panel p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-journal-plus text-danger me-1"></i>Tambah Mata Kuliah Baru</h6>
            <form action="{{ route('matakuliah.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Program Studi</label>
                    <select name="program_studi_id" class="form-select form-select-sm" required>
                        @foreach ($prodis as $p)
                            <option value="{{ $p->id }}">{{ $p->kode_prodi }} — {{ $p->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-5">
                        <label class="form-label small fw-semibold">Kode MK</label>
                        <input type="text" name="kode_mk" class="form-control form-control-sm" placeholder="EF234609" required>
                    </div>
                    <div class="col-3">
                        <label class="form-label small fw-semibold">SKS</label>
                        <input type="number" name="sks" value="3" class="form-control form-control-sm" min="1" max="6" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Semester</label>
                        <input type="number" name="semester_rekomendasi" value="5" class="form-control form-control-sm" min="1" max="8" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk" class="form-control form-control-sm" placeholder="Pemrograman Perangkat Bergerak" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Dosen Pengampu</label>
                    <input type="text" name="dosen_pengampu" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Ruang Kelas</label>
                        <input type="text" name="ruangan" value="IF-105" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Kuota Kelas</label>
                        <input type="number" name="kuota" value="40" class="form-control form-control-sm" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-laravel btn-sm w-100 py-2">Simpan Mata Kuliah</button>
            </form>
        </div>
    </div>
</div>
@endsection
