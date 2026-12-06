@extends('layouts.app')

@section('title', 'Tambah Mahasiswa Baru — SIAKAD Laravel 12')
@section('page_heading', 'Formulir Registrasi Data Mahasiswa Baru')
@section('page_subtitle', 'Validasi server-side Request::validate(), proteksi @csrf, dan unggah foto profil')

@section('content')
<div class="card-panel p-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <h6 class="fw-bold mb-0"><i class="bi bi-person-plus-fill text-danger me-2"></i>Input Biodata & Akademik Mahasiswa</h6>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar</a>
    </div>

    <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">NRP (Nomor Registrasi Pokok)</label>
                <input type="text" name="nrp" value="{{ old('nrp') }}" class="form-control @error('nrp') is-invalid @enderror" placeholder="Contoh: 5025241199" required>
                @error('nrp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Nama Lengkap Mahasiswa</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control @error('nama_lengkap') is-invalid @enderror" placeholder="Nama lengkap sesuai ijazah" required>
                @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-5">
                <label class="form-label small fw-semibold">Email Kampus / Pribadi</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@mhs.its.ac.id" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Program Studi</label>
                <select name="program_studi_id" class="form-select" required>
                    @foreach ($prodis as $p)
                        <option value="{{ $p->id }}" @selected(old('program_studi_id') == $p->id)>{{ $p->kode_prodi }} — {{ $p->nama_prodi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                    <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tahun Angkatan</label>
                <input type="number" name="angkatan" value="{{ old('angkatan', 2024) }}" class="form-control" min="2018" max="2030" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Semester Tempuh</label>
                <input type="number" name="semester" value="{{ old('semester', 5) }}" class="form-control" min="1" max="14" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">IPK Sementara (0.00 - 4.00)</label>
                <input type="number" step="0.01" name="ipk" value="{{ old('ipk', '3.75') }}" class="form-control" min="0" max="4" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status Akademik</label>
                <select name="status_akademik" class="form-select">
                    @foreach (['Aktif', 'Cuti', 'Lulus', 'Nonaktif'] as $st)
                        <option value="{{ $st }}" @selected(old('status_akademik', 'Aktif') === $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                <input type="text" name="telepon" value="{{ old('telepon') }}" class="form-control" placeholder="0812xxxxxxxx">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Foto Profil (Opsional, JPG/PNG maks 2MB)</label>
                <input type="file" name="foto_profil" class="form-control" accept="image/*">
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold">Alamat Domisili</label>
                <textarea name="alamat" rows="2" class="form-control" placeholder="Alamat lengkap di Surabaya / kota asal">{{ old('alamat') }}</textarea>
            </div>
        </div>

        <div class="mt-4 pt-3 border-top text-end">
            <button type="submit" class="btn btn-laravel px-4"><i class="bi bi-save me-1"></i>Simpan Data Mahasiswa</button>
        </div>
    </form>
</div>
@endsection
