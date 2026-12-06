<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Master Program Studi
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_prodi', 15)->unique();
            $table->string('nama_prodi', 120);
            $table->string('fakultas', 120);
            $table->enum('jenjang', ['D3', 'D4', 'S1', 'S2'])->default('S1');
            $table->enum('akreditasi', ['Unggul', 'Baik Sekali', 'Baik'])->default('Unggul');
            $table->string('kaprodi', 120)->nullable();
            $table->timestamps();
        });

        // 2. Tabel Utama Mahasiswa
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studis')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nrp', 20)->unique();
            $table->string('nama_lengkap', 120);
            $table->string('email', 120)->unique();
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->unsignedSmallInteger('angkatan')->default(2024);
            $table->unsignedTinyInteger('semester')->default(5);
            $table->decimal('ipk', 3, 2)->default(0.00);
            $table->enum('status_akademik', ['Aktif', 'Cuti', 'Lulus', 'Nonaktif'])->default('Aktif');
            $table->string('telepon', 25)->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['program_studi_id', 'status_akademik']);
            $table->index('angkatan');
        });

        // 3. Tabel Master Mata Kuliah
        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->constrained('program_studis')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('kode_mk', 20)->unique();
            $table->string('nama_mk', 150);
            $table->unsignedTinyInteger('sks')->default(3);
            $table->unsignedTinyInteger('semester_rekomendasi')->default(5);
            $table->string('dosen_pengampu', 120);
            $table->string('ruangan', 60)->default('IF-101');
            $table->unsignedSmallInteger('kuota')->default(45);
            $table->timestamps();
        });

        // 4. Tabel Relasi Pengambilan KRS & Nilai Akademik (Many-to-Many Pivot)
        Schema::create('krs_mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->cascadeOnDelete();
            $table->string('tahun_ajaran', 30)->default('2026/2027 Gasal');
            $table->enum('nilai_huruf', ['A', 'AB', 'B', 'BC', 'C', 'D', 'E'])->nullable();
            $table->decimal('indeks_nilai', 3, 2)->nullable();
            $table->enum('status_krs', ['Disetujui', 'Menunggu'])->default('Disetujui');
            $table->timestamps();

            $table->unique(['mahasiswa_id', 'mata_kuliah_id', 'tahun_ajaran'], 'uq_krs_mhs_mk_ta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs_mahasiswas');
        Schema::dropIfExists('mata_kuliahs');
        Schema::dropIfExists('mahasiswas');
        Schema::dropIfExists('program_studis');
    }
};
