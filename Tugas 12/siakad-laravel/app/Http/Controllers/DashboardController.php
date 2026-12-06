<?php

namespace App\Http\Controllers;

use App\Models\KrsMahasiswa;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $mahasiswaAktif = Mahasiswa::where('status_akademik', 'Aktif')->count();
        $rataIpk        = (float) Mahasiswa::avg('ipk');
        $cumlaudeCount  = Mahasiswa::where('ipk', '>=', 3.51)->count();
        $totalProdi     = ProgramStudi::count();
        $totalMk        = MataKuliah::count();
        $totalKrs       = KrsMahasiswa::count();

        $sebaranProdi = ProgramStudi::withCount('mahasiswas')
            ->orderByDesc('mahasiswas_count')
            ->get();

        $topMahasiswa = Mahasiswa::with('programStudi')
            ->orderByDesc('ipk')
            ->limit(5)
            ->get();

        $recentMahasiswa = Mahasiswa::with('programStudi')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalMahasiswa',
            'mahasiswaAktif',
            'rataIpk',
            'cumlaudeCount',
            'totalProdi',
            'totalMk',
            'totalKrs',
            'sebaranProdi',
            'topMahasiswa',
            'recentMahasiswa'
        ));
    }
}
