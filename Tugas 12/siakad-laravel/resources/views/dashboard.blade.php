@extends('layouts.app')

@section('title', 'Dashboard Akademik — SIAKAD Laravel 12')
@section('page_heading', 'Dashboard Analitik Akademik')
@section('page_subtitle', 'Ringkasan data mahasiswa, rata-rata IPK, sebaran program studi, dan pengambilan KRS')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-panel p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Total Mahasiswa</div>
                    <div class="fs-3 fw-bold text-dark">{{ $totalMahasiswa }}</div>
                    <small class="text-success fw-semibold">{{ $mahasiswaAktif }} Berstatus Aktif</small>
                </div>
                <div class="rounded-3 p-3 bg-danger-subtle text-danger"><i class="bi bi-people-fill fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-panel p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Rata-Rata IPK Kampus</div>
                    <div class="fs-3 fw-bold text-primary">{{ number_format($rataIpk, 2) }}</div>
                    <small class="text-muted">Skala Maksimal 4.00</small>
                </div>
                <div class="rounded-3 p-3 bg-primary-subtle text-primary"><i class="bi bi-award-fill fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-panel p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Kandidat Cumlaude</div>
                    <div class="fs-3 fw-bold text-success">{{ $cumlaudeCount }}</div>
                    <small class="text-muted">IPK &ge; 3.51</small>
                </div>
                <div class="rounded-3 p-3 bg-success-subtle text-success"><i class="bi bi-stars fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-panel p-3 px-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Program Studi & MK</div>
                    <div class="fs-3 fw-bold text-warning-emphasis">{{ $totalProdi }} <span class="fs-6 text-muted">/ {{ $totalMk }} MK</span></div>
                    <small class="text-muted">{{ $totalKrs }} Pengambilan KRS</small>
                </div>
                <div class="rounded-3 p-3 bg-warning-subtle text-warning-emphasis"><i class="bi bi-journal-code fs-4"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill text-danger me-2"></i>Sebaran Mahasiswa per Program Studi</h6>
                <a href="{{ route('prodi.index') }}" class="small text-decoration-none">Kelola Prodi &rarr;</a>
            </div>
            <canvas id="prodiChart" height="145"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Peringkat IPK Tertinggi</h6>
                <a href="{{ route('mahasiswa.index', ['sort' => 'ipk_desc']) }}" class="small text-decoration-none">Semua &rarr;</a>
            </div>
            <div class="list-group list-group-flush small">
                @foreach ($topMahasiswa as $m)
                    <a href="{{ route('mahasiswa.show', $m) }}" class="list-group-item list-group-item-action px-0 py-2 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar-circle">{{ strtoupper(substr($m->nama_lengkap, 0, 2)) }}</span>
                            <div>
                                <div class="fw-bold text-dark">{{ $m->nama_lengkap }}</div>
                                <div class="text-muted">{{ $m->nrp }} &bull; {{ $m->programStudi->kode_prodi ?? '-' }}</div>
                            </div>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-6">{{ number_format((float)$m->ipk, 2) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="card-panel p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Data Mahasiswa Terdaftar Terbaru</h6>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-laravel btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Tambah Mahasiswa</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>NRP</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Angkatan / Sem</th>
                    <th>IPK</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentMahasiswa as $m)
                    <tr>
                        <td class="fw-bold font-monospace text-danger">{{ $m->nrp }}</td>
                        <td class="fw-semibold">{{ $m->nama_lengkap }}</td>
                        <td>{{ $m->programStudi->nama_prodi ?? '-' }}</td>
                        <td>{{ $m->angkatan }} (Sem {{ $m->semester }})</td>
                        <td class="fw-bold">{{ number_format((float)$m->ipk, 2) }}</td>
                        <td><span class="badge bg-success">{{ $m->status_akademik }}</span></td>
                        <td><a href="{{ route('mahasiswa.show', $m) }}" class="btn btn-outline-primary btn-sm">Profil & KRS</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const prodiLabels = @json($sebaranProdi->pluck('nama_prodi'));
const prodiCounts = @json($sebaranProdi->pluck('mahasiswas_count'));

new Chart(document.getElementById('prodiChart'), {
    type: 'bar',
    data: {
        labels: prodiLabels,
        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: prodiCounts,
            backgroundColor: ['#DC2626', '#2563EB', '#0D9488', '#F59E0B', '#6366F1'],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
@endpush
