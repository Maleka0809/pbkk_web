<?php

namespace App\Http\Controllers;

use App\Models\KrsMahasiswa;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $filters    = $request->only(['q', 'prodi', 'status', 'angkatan', 'sort']);
        $mahasiswas = Mahasiswa::with('programStudi')
            ->withCount('krsItems')
            ->filter($filters)
            ->paginate(6)
            ->withQueryString();

        $prodis    = ProgramStudi::orderBy('kode_prodi')->get();
        $angkatans = Mahasiswa::select('angkatan')->distinct()->orderByDesc('angkatan')->pluck('angkatan');

        return view('mahasiswa.index', compact('mahasiswas', 'prodis', 'angkatans', 'filters'));
    }

    public function create()
    {
        $prodis = ProgramStudi::orderBy('nama_prodi')->get();
        return view('mahasiswa.create', compact('prodis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nrp'              => 'required|digits_between:8,15|unique:mahasiswas,nrp',
            'nama_lengkap'     => 'required|string|min:3|max:120',
            'email'            => 'required|email|max:120|unique:mahasiswas,email',
            'program_studi_id' => 'required|exists:program_studis,id',
            'jenis_kelamin'    => 'required|in:L,P',
            'angkatan'         => 'required|integer|min:2018|max:2030',
            'semester'         => 'required|integer|min:1|max:14',
            'ipk'              => 'required|numeric|min:0|max:4.00',
            'status_akademik'  => 'required|in:Aktif,Cuti,Lulus,Nonaktif',
            'telepon'          => 'nullable|string|max:25',
            'alamat'           => 'nullable|string|max:500',
            'foto_profil'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $dir  = public_path('uploads/mahasiswa');
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $filename = 'mhs_' . $validated['nrp'] . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['foto_profil'] = $filename;
        }

        $mhs = Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', "Data mahasiswa {$mhs->nama_lengkap} (NRP {$mhs->nrp}) berhasil ditambahkan!");
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['programStudi', 'krsItems.mataKuliah']);
        $totalSks = $mahasiswa->krsItems->sum(fn($item) => $item->mataKuliah->sks ?? 0);

        $takenIds = $mahasiswa->krsItems->pluck('mata_kuliah_id')->toArray();
        $availableMks = MataKuliah::with('programStudi')
            ->whereNotIn('id', $takenIds)
            ->orderBy('kode_mk')
            ->get();

        return view('mahasiswa.show', compact('mahasiswa', 'totalSks', 'availableMks'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = ProgramStudi::orderBy('nama_prodi')->get();
        return view('mahasiswa.edit', compact('mahasiswa', 'prodis'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nrp'              => 'required|digits_between:8,15|unique:mahasiswas,nrp,' . $mahasiswa->id,
            'nama_lengkap'     => 'required|string|min:3|max:120',
            'email'            => 'required|email|max:120|unique:mahasiswas,email,' . $mahasiswa->id,
            'program_studi_id' => 'required|exists:program_studis,id',
            'jenis_kelamin'    => 'required|in:L,P',
            'angkatan'         => 'required|integer|min:2018|max:2030',
            'semester'         => 'required|integer|min:1|max:14',
            'ipk'              => 'required|numeric|min:0|max:4.00',
            'status_akademik'  => 'required|in:Aktif,Cuti,Lulus,Nonaktif',
            'telepon'          => 'nullable|string|max:25',
            'alamat'           => 'nullable|string|max:500',
            'foto_profil'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $dir  = public_path('uploads/mahasiswa');
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            if ($mahasiswa->foto_profil && is_file($dir . '/' . $mahasiswa->foto_profil)) {
                @unlink($dir . '/' . $mahasiswa->foto_profil);
            }
            $filename = 'mhs_' . $validated['nrp'] . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $validated['foto_profil'] = $filename;
        }

        $mahasiswa->update($validated);

        return redirect()
            ->route('mahasiswa.show', $mahasiswa)
            ->with('success', "Data akademik {$mahasiswa->nama_lengkap} berhasil diperbarui.");
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $nama = $mahasiswa->nama_lengkap;
        $mahasiswa->delete(); // Soft Delete Eloquent

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', "Data mahasiswa {$nama} berhasil diarsipkan (Soft Delete).");
    }

    public function storeKrs(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'nilai_huruf'    => 'nullable|in:A,AB,B,BC,C,D,E',
        ]);

        $bobotMap = [
            'A' => 4.00, 'AB' => 3.50, 'B' => 3.00,
            'BC' => 2.50, 'C' => 2.00, 'D' => 1.00, 'E' => 0.00,
        ];

        $huruf = $data['nilai_huruf'] ?? null;

        KrsMahasiswa::firstOrCreate(
            [
                'mahasiswa_id'   => $mahasiswa->id,
                'mata_kuliah_id' => $data['mata_kuliah_id'],
                'tahun_ajaran'   => '2026/2027 Gasal',
            ],
            [
                'nilai_huruf'  => $huruf,
                'indeks_nilai' => $huruf ? $bobotMap[$huruf] : null,
                'status_krs'   => 'Disetujui',
            ]
        );

        return redirect()
            ->route('mahasiswa.show', $mahasiswa)
            ->with('success', 'Mata kuliah berhasil ditambahkan ke Kartu Rencana Studi (KRS).');
    }

    public function destroyKrs(Mahasiswa $mahasiswa, KrsMahasiswa $krs)
    {
        if ($krs->mahasiswa_id === $mahasiswa->id) {
            $krs->delete();
        }

        return redirect()
            ->route('mahasiswa.show', $mahasiswa)
            ->with('success', 'Mata kuliah berhasil dihapus dari KRS mahasiswa.');
    }
}
