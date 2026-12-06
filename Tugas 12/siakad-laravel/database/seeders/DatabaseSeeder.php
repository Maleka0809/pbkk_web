<?php

namespace Database\Seeders;

use App\Models\KrsMahasiswa;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Master Program Studi FTEIC ITS
        $prodis = [
            ['kode_prodi' => 'IF',  'nama_prodi' => 'S1 Teknik Informatika',       'fakultas' => 'FTEIC', 'jenjang' => 'S1', 'akreditasi' => 'Unggul',      'kaprodi' => 'Prof. Dr. Eng. Chastine Fatichah, S.Kom., M.Kom.'],
            ['kode_prodi' => 'SI',  'nama_prodi' => 'S1 Sistem Informasi',         'fakultas' => 'FTEIC', 'jenjang' => 'S1', 'akreditasi' => 'Unggul',      'kaprodi' => 'Dr. Mudjahidin, S.T., M.T.'],
            ['kode_prodi' => 'RPL', 'nama_prodi' => 'S1 Rekayasa Perangkat Lunak', 'fakultas' => 'FTEIC', 'jenjang' => 'S1', 'akreditasi' => 'Baik Sekali', 'kaprodi' => 'Fajar Baskoro, S.Kom., M.T.'],
            ['kode_prodi' => 'KA',  'nama_prodi' => 'S1 Rekayasa Kecerdasan Artifisial', 'fakultas' => 'FTEIC', 'jenjang' => 'S1', 'akreditasi' => 'Baik Sekali', 'kaprodi' => 'Dr. Wahyu Suadi, S.Kom., M.Kom.'],
            ['kode_prodi' => 'TI',  'nama_prodi' => 'S1 Teknologi Informasi',      'fakultas' => 'FTEIC', 'jenjang' => 'S1', 'akreditasi' => 'Unggul',      'kaprodi' => 'Dr. Henning Titi Ciptaningtyas, S.Kom., M.Kom.'],
        ];

        $prodiMap = [];
        foreach ($prodis as $p) {
            $created = ProgramStudi::create($p);
            $prodiMap[$p['kode_prodi']] = $created->id;
        }

        // 2. Seed Master Mata Kuliah
        $mks = [
            ['program_studi_id' => $prodiMap['IF'],  'kode_mk' => 'EF234501', 'nama_mk' => 'Pemrograman Berbasis Kerangka Kerja (PBKK)', 'sks' => 3, 'semester_rekomendasi' => 5, 'dosen_pengampu' => 'Fajar Baskoro, S.Kom., M.T.', 'ruangan' => 'IF-105', 'kuota' => 45],
            ['program_studi_id' => $prodiMap['IF'],  'kode_mk' => 'EF234302', 'nama_mk' => 'Manajemen Basis Data',                       'sks' => 4, 'semester_rekomendasi' => 3, 'dosen_pengampu' => 'ratih Nur Esti Anggraini, S.Kom., M.Sc., Ph.D.', 'ruangan' => 'IF-102', 'kuota' => 45],
            ['program_studi_id' => $prodiMap['IF'],  'kode_mk' => 'EF234504', 'nama_mk' => 'Rekayasa Perangkat Lunak',                   'sks' => 3, 'semester_rekomendasi' => 5, 'dosen_pengampu' => 'Sarwosri, S.Kom., M.T.', 'ruangan' => 'IF-108', 'kuota' => 40],
            ['program_studi_id' => $prodiMap['KA'],  'kode_mk' => 'EK234401', 'nama_mk' => 'Pembelajaran Mesin & Deep Learning',         'sks' => 3, 'semester_rekomendasi' => 4, 'dosen_pengampu' => 'Prof. Drs. Ec. Ir. Riyanarto Sarno, M.Sc., Ph.D.', 'ruangan' => 'IF-201', 'kuota' => 40],
            ['program_studi_id' => $prodiMap['SI'],  'kode_mk' => 'ES234502', 'nama_mk' => 'Arsitektur Enterprise & ERP',                'sks' => 3, 'semester_rekomendasi' => 5, 'dosen_pengampu' => 'Prof. Erma Suryani, S.T., M.T., Ph.D.', 'ruangan' => 'SI-203', 'kuota' => 45],
            ['program_studi_id' => $prodiMap['RPL'], 'kode_mk' => 'ER234601', 'nama_mk' => 'Pengujian & Penjaminan Mutu Perangkat Lunak','sks' => 3, 'semester_rekomendasi' => 6, 'dosen_pengampu' => 'Siti Rochimah, S.T., M.T., Ph.D.', 'ruangan' => 'IF-106', 'kuota' => 35],
            ['program_studi_id' => $prodiMap['TI'],  'kode_mk' => 'ET234503', 'nama_mk' => 'Keamanan Jaringan & Cloud Computing',        'sks' => 3, 'semester_rekomendasi' => 5, 'dosen_pengampu' => 'hudan Studiawan, S.Kom., M.Kom., Ph.D.', 'ruangan' => 'TI-104', 'kuota' => 40],
            ['program_studi_id' => $prodiMap['IF'],  'kode_mk' => 'EF234405', 'nama_mk' => 'Pemrograman Web',                            'sks' => 3, 'semester_rekomendasi' => 4, 'dosen_pengampu' => 'Fajar Baskoro, S.Kom., M.T.', 'ruangan' => 'IF-103', 'kuota' => 45],
        ];

        $mkRecords = [];
        foreach ($mks as $mk) {
            $mkRecords[] = MataKuliah::create($mk);
        }

        // 3. Seed Data Mahasiswa Realistis
        $students = [
            ['program_studi_id' => $prodiMap['IF'],  'nrp' => '5025241189', 'nama_lengkap' => 'Maleka Ghaniya',          'email' => 'malekaghaniya0809@gmail.com',  'jenis_kelamin' => 'P', 'angkatan' => 2024, 'semester' => 5, 'ipk' => 3.92, 'status_akademik' => 'Aktif', 'telepon' => '085731890809', 'alamat' => 'Keputih Tegal Timur, Sukolilo, Surabaya'],
            ['program_studi_id' => $prodiMap['IF'],  'nrp' => '5025241019', 'nama_lengkap' => 'Rizky Pratama Wijaya',    'email' => 'rizky.pratama24@mhs.its.ac.id','jenis_kelamin' => 'L', 'angkatan' => 2024, 'semester' => 5, 'ipk' => 3.78, 'status_akademik' => 'Aktif', 'telepon' => '081234560019', 'alamat' => 'Jl. Gebang Lor No. 42, Sukolilo, Surabaya'],
            ['program_studi_id' => $prodiMap['IF'],  'nrp' => '5025241204', 'nama_lengkap' => 'Nadia Putri Maharani',    'email' => 'nadia.maharani@mhs.its.ac.id', 'jenis_kelamin' => 'P', 'angkatan' => 2024, 'semester' => 5, 'ipk' => 3.85, 'status_akademik' => 'Aktif', 'telepon' => '081355661204', 'alamat' => 'Perum Dosen ITS Blok U-12, Surabaya'],
            ['program_studi_id' => $prodiMap['SI'],  'nrp' => '5026241033', 'nama_lengkap' => 'Bagas Adi Nugroho',       'email' => 'bagas.adi@mhs.its.ac.id',      'jenis_kelamin' => 'L', 'angkatan' => 2024, 'semester' => 5, 'ipk' => 3.64, 'status_akademik' => 'Aktif', 'telepon' => '082144771033', 'alamat' => 'Jl. Mulyosari Utara No. 18, Surabaya'],
            ['program_studi_id' => $prodiMap['RPL'], 'nrp' => '5025231088', 'nama_lengkap' => 'Dimas Arya Saputra',      'email' => 'dimas.arya@mhs.its.ac.id',     'jenis_kelamin' => 'L', 'angkatan' => 2023, 'semester' => 7, 'ipk' => 3.71, 'status_akademik' => 'Aktif', 'telepon' => '081988221088', 'alamat' => 'Jl. Manyar Kertoarjo V No. 9, Surabaya'],
            ['program_studi_id' => $prodiMap['KA'],  'nrp' => '5053241012', 'nama_lengkap' => 'Alya Zahra Kamila',       'email' => 'alya.kamila@mhs.its.ac.id',    'jenis_kelamin' => 'P', 'angkatan' => 2024, 'semester' => 5, 'ipk' => 3.88, 'status_akademik' => 'Aktif', 'telepon' => '085644110012', 'alamat' => 'Jl. Dharmahusada Indah Timur, Surabaya'],
            ['program_studi_id' => $prodiMap['TI'],  'nrp' => '5027241045', 'nama_lengkap' => 'Fajar Ramadhan Hidayat',  'email' => 'fajar.hidayat@mhs.its.ac.id',  'jenis_kelamin' => 'L', 'angkatan' => 2024, 'semester' => 5, 'ipk' => 3.49, 'status_akademik' => 'Aktif', 'telepon' => '087855120045', 'alamat' => 'Jl. Klampis Jaya No. 27, Surabaya'],
            ['program_studi_id' => $prodiMap['SI'],  'nrp' => '5026221007', 'nama_lengkap' => 'Salsabila Nur Azizah',    'email' => 'salsabila.nur@mhs.its.ac.id',  'jenis_kelamin' => 'P', 'angkatan' => 2022, 'semester' => 8, 'ipk' => 3.91, 'status_akademik' => 'Lulus', 'telepon' => '081233991007', 'alamat' => 'Jl. Kertajaya Indah Tengah, Surabaya'],
            ['program_studi_id' => $prodiMap['RPL'], 'nrp' => '5025241155', 'nama_lengkap' => 'KevinJonathan Santoso',  'email' => 'kevin.santoso@mhs.its.ac.id',  'jenis_kelamin' => 'L', 'angkatan' => 2024, 'semester' => 5, 'ipk' => 3.28, 'status_akademik' => 'Cuti',  'telepon' => '081377881155', 'alamat' => 'CitraLand Bukit Golf, Surabaya'],
            ['program_studi_id' => $prodiMap['IF'],  'nrp' => '5025251021', 'nama_lengkap' => 'Clarissa Aurelia Putri',  'email' => 'clarissa.putri@mhs.its.ac.id', 'jenis_kelamin' => 'P', 'angkatan' => 2025, 'semester' => 3, 'ipk' => 3.76, 'status_akademik' => 'Aktif', 'telepon' => '085211441021', 'alamat' => 'Wisata Menur Pumpungan, Surabaya'],
        ];

        $mhsRecords = [];
        foreach ($students as $s) {
            $mhsRecords[] = Mahasiswa::create($s);
        }

        // 4. Seed Pengambilan KRS & Nilai
        $krsPairs = [
            [$mhsRecords[0]->id, $mkRecords[0]->id, 'A',  4.00],
            [$mhsRecords[0]->id, $mkRecords[1]->id, 'A',  4.00],
            [$mhsRecords[0]->id, $mkRecords[2]->id, 'AB', 3.50],
            [$mhsRecords[0]->id, $mkRecords[7]->id, 'A',  4.00],
            [$mhsRecords[1]->id, $mkRecords[0]->id, 'AB', 3.50],
            [$mhsRecords[1]->id, $mkRecords[2]->id, 'A',  4.00],
            [$mhsRecords[2]->id, $mkRecords[0]->id, 'A',  4.00],
            [$mhsRecords[3]->id, $mkRecords[4]->id, 'A',  4.00],
            [$mhsRecords[5]->id, $mkRecords[3]->id, 'A',  4.00],
        ];

        foreach ($krsPairs as [$mId, $mkId, $huruf, $indeks]) {
            KrsMahasiswa::create([
                'mahasiswa_id'   => $mId,
                'mata_kuliah_id' => $mkId,
                'tahun_ajaran'   => '2026/2027 Gasal',
                'nilai_huruf'    => $huruf,
                'indeks_nilai'   => $indeks,
                'status_krs'     => 'Disetujui',
            ]);
        }
    }
}
