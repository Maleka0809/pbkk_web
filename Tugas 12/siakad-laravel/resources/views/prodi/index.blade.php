@extends('layouts.app')

@section('title', 'Master Program Studi — SIAKAD Laravel 12')
@section('page_heading', 'Manajemen Master Program Studi')
@section('page_subtitle', 'Relasi One-to-Many (hasMany) terhadap Mahasiswa & Mata Kuliah beserta proteksi integritas Foreign Key')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-panel p-4">
            <h6 class="fw-bold mb-3">Daftar Program Studi Terdaftar</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Program Studi & Kaprodi</th>
                            <th>Fakultas</th>
                            <th>Akreditasi</th>
                            <th class="text-center">Mahasiswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($prodis as $p)
                            <tr>
                                <td class="fw-bold font-monospace text-danger">{{ $p->kode_prodi }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $p->nama_prodi }} ({{ $p->jenjang }})</div>
                                    <div class="text-muted" style="font-size:11.5px;">Kaprodi: {{ $p->kaprodi ?? '-' }}</div>
                                </td>
                                <td>{{ $p->fakultas }}</td>
                                <td>
                                    <span class="badge {{ $p->akreditasi === 'Unggul' ? 'bg-success' : 'bg-primary' }}">{{ $p->akreditasi }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger-subtle text-danger border">{{ $p->mahasiswas_count }} Mhs</span>
                                </td>
                                <td>
                                    <form action="{{ route('prodi.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus Program Studi ini?')">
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
            <h6 class="fw-bold mb-3"><i class="bi bi-building-add text-danger me-1"></i>Tambah Program Studi Baru</h6>
            <form action="{{ route('prodi.store') }}" method="POST">
                @csrf
                <div class="row g-2 mb-2">
                    <div class="col-5">
                        <label class="form-label small fw-semibold">Kode Prodi</label>
                        <input type="text" name="kode_prodi" class="form-control form-control-sm" placeholder="TK / DS" required>
                    </div>
                    <div class="col-7">
                        <label class="form-label small fw-semibold">Jenjang</label>
                        <select name="jenjang" class="form-select form-select-sm">
                            <option value="S1">Sarjana (S1)</option>
                            <option value="D4">Sarjana Terapan (D4)</option>
                            <option value="S2">Magister (S2)</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Program Studi</label>
                    <input type="text" name="nama_prodi" class="form-control form-control-sm" placeholder="S1 Sains Data" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Fakultas</label>
                    <input type="text" name="fakultas" value="FTEIC" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Status Akreditasi</label>
                    <select name="akreditasi" class="form-select form-select-sm">
                        <option value="Unggul">Unggul</option>
                        <option value="Baik Sekali">Baik Sekali</option>
                        <option value="Baik">Baik</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ketua Program Studi</label>
                    <input type="text" name="kaprodi" class="form-control form-control-sm" placeholder="Nama lengkap & gelar">
                </div>
                <button type="submit" class="btn btn-laravel btn-sm w-100 py-2">Simpan Program Studi</button>
            </form>
        </div>
    </div>
</div>
@endsection
