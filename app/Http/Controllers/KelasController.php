<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Ambil daftar seluruh kelas yang terdaftar.
     */
    public function index(Request $request)
    {
        $query = Kelas::query();

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->string('tingkat'));
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('tingkat')->orderBy('nama')->get(),
        ]);
    }

    /**
     * Tambahkan kelas baru (khusus Administrator).
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang dapat menambahkan kelas baru.',
            ], 403);
        }

        $validated = $request->validate([
            'tingkat' => 'required|in:10,11,12',
            'jurusan' => 'required|string|max:40',
        ], [
            'tingkat.required' => 'Tingkat kelas (10, 11, atau 12) wajib dipilih.',
            'tingkat.in' => 'Tingkat kelas hanya boleh 10, 11, atau 12.',
            'jurusan.required' => 'Nama jurusan / rombel wajib diisi.',
        ]);

        $romawiMap = [
            '10' => 'X',
            '11' => 'XI',
            '12' => 'XII',
        ];

        $jurusanClean = strtoupper(trim(preg_replace('/\s+/', ' ', $validated['jurusan'])));
        // Hapus prefix tingkat jika admin terlanjur menuliskannya di kolom jurusan
        $jurusanClean = trim(preg_replace('/^(XII|XI|X|12|11|10)[\s\-_\/]+/i', '', $jurusanClean));
        if ($jurusanClean === '') {
            return response()->json([
                'success' => false,
                'message' => 'Nama jurusan / rombel tidak valid.',
            ], 422);
        }

        $namaKelas = $romawiMap[$validated['tingkat']] . ' ' . $jurusanClean;

        if (Kelas::where('nama', $namaKelas)->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Kelas {$namaKelas} sudah terdaftar.",
            ], 422);
        }

        $kelas = Kelas::create([
            'nama' => $namaKelas,
            'tingkat' => $validated['tingkat'],
            'jurusan' => $jurusanClean,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Kelas {$kelas->nama} berhasil ditambahkan.",
            'data' => $kelas,
        ], 201);
    }
}
