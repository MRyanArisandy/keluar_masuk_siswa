<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50)->unique();
            $table->enum('tingkat', ['10', '11', '12']);
            $table->string('jurusan', 50);
            $table->timestamps();
        });

        // Backfill kelas yang sudah tercatat di tabel users dan perizinan_siswa
        $existingClasses = collect()
            ->merge(DB::table('users')->whereNotNull('kelas')->pluck('kelas'))
            ->merge(DB::table('perizinan_siswa')->whereNotNull('kelas')->pluck('kelas'))
            ->map(fn ($item) => trim((string) $item))
            ->filter(fn ($item) => $item !== '' && $item !== '-')
            ->unique();

        $now = now();
        foreach ($existingClasses as $namaKelas) {
            $normalized = strtoupper(preg_replace('/^KELAS\s+/i', '', $namaKelas));
            $tingkat = '10';
            if (preg_match('/^(XII|12)(?=$|[\s\-_\/]|[A-Z0-9])/i', $normalized)) {
                $tingkat = '12';
            } elseif (preg_match('/^(XI|11)(?=$|[\s\-_\/]|[A-Z0-9])/i', $normalized)) {
                $tingkat = '11';
            }

            $jurusan = trim(preg_replace('/^(XII|XI|X|12|11|10)[\s\-_\/]*/i', '', $normalized));
            if ($jurusan === '') {
                $jurusan = $namaKelas;
            }

            DB::table('kelas')->insertOrIgnore([
                'nama' => $namaKelas,
                'tingkat' => $tingkat,
                'jurusan' => $jurusan,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
