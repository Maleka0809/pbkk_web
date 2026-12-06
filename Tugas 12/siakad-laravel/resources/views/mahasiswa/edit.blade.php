@extends('layouts.app')

@section('title', 'Edit Data Mahasiswa — SIAKAD Laravel 12')
@section('page_heading', 'Edit Data Akademik Mahasiswa')
@section('page_subtitle', 'Pembaruan data menggunakan Route Model Binding & Method Spoofing @method("PUT")')

@section('content')
<div class="card-panel p-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square text-danger me-2"></i>Perbarui Data: {{ $mahasiswa->nama_lengkap }} ({{ $mahasiswa->nrp }})</h6>
        <a href="{{ route('mahasiswa.show', $mahasiswa) }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Profil</a>
    </div>

    <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">NRP</label>
                <input type="text" name="nrp" value="{{ old('nrp', $mahasiswa->nrp) }}" class="form-control" required>
            </div>
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $mahasiswa->nama_lengkap) }}" class="form-control" required>
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Program Studi</label>
                <select name="program_studi_id" class="form-select" required>
                    @foreach ($prodis as $p)
                        <option value="{{ $p->id }}" @selected(old('program_studi_id', $mahasiswa->program_studi_id) == $p->id)>{{ $p->kode_prodi }} — {{ $p->nama_prodi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="L" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin) === 'P')>Perempuan (P)</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold">Angkatan</label>
                <input type="number" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Semester</label>
                <input type="number" name="semester" value="{{ old('semester', $mahasiswa->semester) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">IPK</label>
                <input type="number" step="0.01" name="ipk" value="{{ old('ipk', $mahasiswa->ipk) }}" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status Akademik</label>
                <select name="status_akademik" class="form-select">
                    @foreach (['Aktif', 'Cuti', 'Lulus', 'Nonaktif'] as $st)
                        <option value="{{ $st }}" @selected(old('status_akademik', $mahasiswa->status_akademik) === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $mahasiswa->telepon) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Ganti Foto Profil (Opsional)</label>
                <input type="file" name="foto_profil" class="form-control" accept="image/*">
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Alamat Domisili</label>
                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top text-end">
            <button type="submit" class="btn btn-laravel px-4"><i class="bi bi-check2-circle me-1"></i>Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
