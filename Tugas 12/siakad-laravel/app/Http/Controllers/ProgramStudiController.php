<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function index()
    {
        $prodis = ProgramStudi::withCount(['mahasiswas', 'mataKuliahs'])
            ->orderBy('kode_prodi')
            ->get();

        return view('prodi.index', compact('prodis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:15|unique:program_studis,kode_prodi',
            'nama_prodi' => 'required|string|min:4|max:120',
            'fakultas'   => 'required|string|max:120',
            'jenjang'    => 'required|in:D3,D4,S1,S2',
            'akreditasi' => 'required|in:Unggul,Baik Sekali,Baik',
            'kaprodi'    => 'nullable|string|max:120',
        ]);

        $validated['kode_prodi'] = strtoupper(trim($validated['kode_prodi']));
        ProgramStudi::create($validated);

        return redirect()->route('prodi.index')->with('success', 'Program Studi baru berhasil ditambahkan.');
    }

    public function update(Request $request, ProgramStudi $prodi)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|string|max:15|unique:program_studis,kode_prodi,' . $prodi->id,
            'nama_prodi' => 'required|string|min:4|max:120',
            'fakultas'   => 'required|string|max:120',
            'jenjang'    => 'required|in:D3,D4,S1,S2',
            'akreditasi' => 'required|in:Unggul,Baik Sekali,Baik',
            'kaprodi'    => 'nullable|string|max:120',
        ]);

        $prodi->update($validated);
        return redirect()->route('prodi.index')->with('success', "Program Studi {$prodi->nama_prodi} berhasil diperbarui.");
    }

    public function destroy(ProgramStudi $prodi)
    {
        $count = $prodi->mahasiswas()->count();
        if ($count > 0) {
            return redirect()->route('prodi.index')
                ->with('error', "Gagal menghapus: masih terdapat {$count} mahasiswa aktif pada {$prodi->nama_prodi}!");
        }

        $prodi->delete();
        return redirect()->route('prodi.index')->with('success', 'Program Studi berhasil dihapus.');
    }
}
