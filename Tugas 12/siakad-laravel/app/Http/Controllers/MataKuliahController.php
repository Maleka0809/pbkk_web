<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('q');
        $prodiId = $request->get('prodi');

        $mataKuliahs = MataKuliah::with('programStudi')
            ->withCount('mahasiswas')
            ->when($keyword, function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('kode_mk', 'like', "%{$keyword}%")
                        ->orWhere('nama_mk', 'like', "%{$keyword}%")
                        ->orWhere('dosen_pengampu', 'like', "%{$keyword}%");
                });
            })
            ->when($prodiId, fn($q) => $q->where('program_studi_id', $prodiId))
            ->orderBy('kode_mk')
            ->get();

        $prodis = ProgramStudi::orderBy('kode_prodi')->get();

        return view('matakuliah.index', compact('mataKuliahs', 'prodis', 'keyword', 'prodiId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_studi_id'     => 'required|exists:program_studis,id',
            'kode_mk'              => 'required|string|max:20|unique:mata_kuliahs,kode_mk',
            'nama_mk'              => 'required|string|min:3|max:150',
            'sks'                  => 'required|integer|min:1|max:6',
            'semester_rekomendasi' => 'required|integer|min:1|max:8',
            'dosen_pengampu'       => 'required|string|max:120',
            'ruangan'              => 'required|string|max:60',
            'kuota'                => 'required|integer|min:5|max:200',
        ]);

        $validated['kode_mk'] = strtoupper(trim($validated['kode_mk']));
        MataKuliah::create($validated);

        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah baru berhasil disimpan.');
    }

    public function destroy(MataKuliah $matakuliah)
    {
        $matakuliah->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}
