@extends('layouts.app')

@section('title', 'Manajemen Data Mahasiswa — SIAKAD Laravel 12')
@section('page_heading', 'Manajemen Data Mahasiswa (Resource CRUD)')
@section('page_subtitle', 'Pencarian multi-kriteria dengan Eloquent Scope, Pagination Bootstrap 5, dan Soft Delete')

@section('content')
<div class="card-panel p-4 mb-4">
    <form action="{{ route('mahasiswa.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Pencarian Cepat</label>
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Ketik NRP, nama, atau email...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Program Studi</label>
            <select name="prodi" class="form-select form-select-sm">
                <option value="">Semua Program Studi</option>
                @foreach ($prodis as $p)
                    <option value="{{ $p->id }}" @selected(($filters['prodi'] ?? '') == $p->id)>{{ $p->kode_prodi }} — {{ $p->nama_prodi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Status Akademik</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                @foreach (['Aktif', 'Cuti', 'Lulus', 'Nonaktif'] as $st)
                    <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Urutkan</label>
            <select name="sort" class="form-select form-select-sm">
                <option value="nrp_asc" @selected(($filters['sort'] ?? '') === 'nrp_asc')>NRP (Ascending)</option>
                <option value="ipk_desc" @selected(($filters['sort'] ?? '') === 'ipk_desc')>IPK Tertinggi</option>
                <option value="nama_asc" @selected(($filters['sort'] ?? '') === 'nama_asc')>Nama A-Z</option>
                <option value="terbaru" @selected(($filters['sort'] ?? '') === 'terbaru')>Input Terbaru</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-laravel btn-sm w-100"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="card-panel p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div class="small text-muted">
            Menampilkan <strong>{{ $mahasiswas->firstItem() ?? 0 }}–{{ $mahasiswas->lastItem() ?? 0 }}</strong> dari total <strong>{{ $mahasiswas->total() }}</strong> mahasiswa
        </div>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-laravel btn-sm px-3">
            <i class="bi bi-person-plus-fill me-1"></i>Tambah Data Mahasiswa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-3">
            <thead class="table-light">
                <tr>
                    <th>Mahasiswa & Email</th>
                    <th>NRP</th>
                    <th>Program Studi</th>
                    <th class="text-center">Angkatan / Sem</th>
                    <th class="text-center">IPK</th>
                    <th class="text-center">MK KRS</th>
                    <th>Status</th>
                    <th class="text-end">Aksi CRUD</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswas as $m)
                    @php
                        $badgeColor = match($m->status_akademik) {
                            'Aktif' => 'bg-success',
                            'Lulus' => 'bg-primary',
                            'Cuti'  => 'bg-warning text-dark',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($m->foto_profil)
                                    <img src="{{ asset('uploads/mahasiswa/' . $m->foto_profil) }}" width="40" height="40" class="rounded-circle object-fit-cover border" alt="Foto">
                                @else
                                    <span class="avatar-circle">{{ strtoupper(substr($m->nama_lengkap, 0, 2)) }}</span>
                                @endif
                                <div>
                                    <div class="fw-bold text-dark">{{ $m->nama_lengkap }}</div>
                                    <div class="text-muted" style="font-size: 11.5px;">{{ $m->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-bold font-monospace text-danger">{{ $m->nrp }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $m->programStudi->kode_prodi ?? '-' }}</span>
                            <span class="ms-1">{{ $m->programStudi->nama_prodi ?? '-' }}</span>
                        </td>
                        <td class="text-center">{{ $m->angkatan }} / Sem {{ $m->semester }}</td>
                        <td class="text-center fw-bold {{ $m->ipk >= 3.51 ? 'text-success' : 'text-dark' }}">{{ number_format((float)$m->ipk, 2) }}</td>
                        <td class="text-center"><span class="badge bg-primary-subtle text-primary">{{ $m->krs_items_count }} MK</span></td>
                        <td><span class="badge {{ $badgeColor }}">{{ $m->status_akademik }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('mahasiswa.show', $m) }}" class="btn btn-outline-primary btn-sm" title="Detail & KRS"><i class="bi bi-eye"></i> KRS</a>
                            <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-outline-secondary btn-sm" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('mahasiswa.destroy', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Arsipkan data mahasiswa {{ $m->nama_lengkap }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ditemukan data mahasiswa yang sesuai dengan filter pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $mahasiswas->links() }}
    </div>
</div>
@endsection
