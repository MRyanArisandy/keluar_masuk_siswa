<?php

namespace App\Http\Controllers;

use App\Models\PerizinanSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PerizinanController extends Controller
{
    /**
     * Ambil data perizinan siswa sesuai peran pengguna.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = PerizinanSiswa::query();

        if ($user->role === 'siswa') {
            $query->where(function ($q) use ($user) {
                $q->where('nisn', $user->nisn_nip)
                  ->orWhere('nama', $user->name);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $data = $query->orderBy('tanggal', 'desc')
                      ->orderBy('jam_keluar', 'desc')
                      ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Simpan permohonan izin baru dari siswa.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!in_array($user->role, ['siswa', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya akun siswa yang dapat mengajukan permohonan izin keluar.',
            ], 403);
        }

        // Pembatasan akses formulir hanya pada jam operasional aktif pukul 07.00 hingga 15.30 WIB
        $now = Carbon::now(PerizinanSiswa::TIMEZONE);
        $currentTime = $now->format('H:i');

        if ($currentTime < PerizinanSiswa::OPERATIONAL_START || $currentTime > PerizinanSiswa::OPERATIONAL_END) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan izin hanya dapat dilakukan pada jam operasional sekolah (07:00 - 15:30 WIB). Saat ini pukul ' . $currentTime . ' WIB.',
            ], 422);
        }

        $rules = [
            'tanggal' => 'required|date',
            'jam_keluar' => 'required|date_format:H:i|after_or_equal:07:00|before_or_equal:15:30',
            'jam_kembali' => 'required|date_format:H:i|after:jam_keluar|before_or_equal:16:00',
            'alasan' => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ];

        if ($user->role === 'admin') {
            $rules['nama'] = 'required|string|max:150';
            $rules['nisn'] = 'nullable|string|max:30';
            $rules['kelas'] = 'required|string|max:50';
        }

        $validated = $request->validate($rules, [
            'jam_keluar.date_format' => 'Format jam keluar harus HH:MM.',
            'jam_keluar.after_or_equal' => 'Jam keluar minimal pukul 07:00 WIB.',
            'jam_keluar.before_or_equal' => 'Jam keluar maksimal pukul 15:30 WIB.',
            'jam_kembali.date_format' => 'Format perkiraan jam kembali harus HH:MM.',
            'jam_kembali.after' => 'Perkiraan jam kembali harus lebih besar dari jam keluar.',
            'jam_kembali.before_or_equal' => 'Perkiraan jam kembali maksimal pukul 16:00 WIB.',
        ]);

        if ($user->role === 'siswa') {
            $validated['nama'] = $user->name;
            $validated['nisn'] = $user->nisn_nip;
            $validated['kelas'] = $user->kelas ?? '-';
        }

        return DB::transaction(function () use ($validated) {
            // Cek proteksi izin ganda dengan pessimistic lock untuk mencegah race condition
            $activePermit = PerizinanSiswa::where(function ($q) use ($validated) {
                if (!empty($validated['nisn'])) {
                    $q->where('nisn', $validated['nisn'])
                      ->orWhere('nama', $validated['nama']);
                } else {
                    $q->where('nama', $validated['nama']);
                }
            })
                ->whereIn('status', ['PENDING', 'DISETUJUI'])
                ->lockForUpdate()
                ->first();

            if ($activePermit) {
                $warning = $activePermit->status === 'PENDING'
                    ? 'Anda masih memiliki permohonan izin yang berstatus PENDING. Harap tunggu persetujuan Guru Piket atau batalkan pengajuan sebelumnya.'
                    : 'Izin keluar Anda sebelumnya masih berstatus DISETUJUI dan belum dikonfirmasi kembali oleh Guru Piket/Satpam Gerbang.';

                return response()->json([
                    'success' => false,
                    'message' => $warning,
                    'active_permit' => $activePermit,
                ], 422);
            }

            $validated['status'] = 'PENDING';
            $permit = PerizinanSiswa::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Permohonan izin keluar berhasil diajukan.',
                'data' => $permit,
            ], 201);
        });
    }

    /**
     * Guru Piket atau Admin menyetujui / menolak izin (dilindungi Transaction + lockForUpdate).
     */
    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['guru', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Guru Piket atau Admin yang berwenang memproses persetujuan izin.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:DISETUJUI,DITOLAK',
            'catatan_guru' => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($id, $validated, $user) {
            $permit = PerizinanSiswa::where('id', $id)->lockForUpdate()->firstOrFail();

            if ($permit->status !== 'PENDING') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan izin ini sudah diproses sebelumnya oleh petugas lain (Status saat ini: ' . $permit->status . ').',
                    'data' => $permit,
                ], 409);
            }

            $permit->status = $validated['status'];
            $permit->guru_piket = $user->name;

            if (isset($validated['catatan_guru'])) {
                $permit->catatan_guru = $validated['catatan_guru'];
            }

            $permit->save();

            return response()->json([
                'success' => true,
                'message' => 'Status izin berhasil diubah menjadi ' . $permit->status . '.',
                'data' => $permit,
            ]);
        });
    }

    /**
     * Konfirmasi siswa telah kembali ke sekolah (khusus Guru Piket, Satpam Gerbang, atau Admin).
     * Mendukung fitur bypass manual disertai pencatatan petugas & alasan.
     */
    public function konfirmasiKembali(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['guru', 'satpam', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Wewenang konfirmasi kepulangan telah dipindahkan sepenuhnya ke Guru Piket atau Satpam Gerbang.',
            ], 403);
        }

        $validated = $request->validate([
            'is_bypass' => 'sometimes|boolean',
            'jam_kembali_aktual' => 'nullable|date_format:H:i',
            'catatan_bypass' => 'required_if:is_bypass,true|nullable|string|max:500',
        ], [
            'jam_kembali_aktual.date_format' => 'Format jam kembali aktual harus HH:MM.',
            'catatan_bypass.required_if' => 'Alasan bypass manual wajib diisi.',
        ]);

        return DB::transaction(function () use ($id, $validated, $user) {
            $permit = PerizinanSiswa::where('id', $id)->lockForUpdate()->firstOrFail();

            if ($permit->status !== 'DISETUJUI') {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfirmasi gagal karena izin sudah berstatus ' . $permit->status . '.',
                    'data' => $permit,
                ], 409);
            }

            $isBypass = (bool) ($validated['is_bypass'] ?? false);
            $roleLabel = match ($user->role) {
                'guru' => 'Guru Piket',
                'satpam' => 'Satpam Gerbang',
                'admin' => 'Administrator',
                default => strtoupper($user->role),
            };

            $permit->status = 'SELESAI';
            $permit->jam_kembali_aktual = $validated['jam_kembali_aktual']
                ?? Carbon::now(PerizinanSiswa::TIMEZONE)->format('H:i');
            $permit->is_bypass = $isBypass;
            $permit->catatan_bypass = $validated['catatan_bypass'] ?? null;
            $permit->dikonfirmasi_oleh = $user->name . ' (' . $roleLabel . ($isBypass ? ' - Bypass Manual' : '') . ')';
            $permit->save();

            return response()->json([
                'success' => true,
                'message' => $isBypass
                    ? 'Izin berhasil diselesaikan melalui Bypass Manual oleh ' . $roleLabel . '.'
                    : 'Siswa telah dikonfirmasi kembali ke sekolah oleh ' . $roleLabel . '.',
                'data' => $permit,
            ]);
        });
    }

    /**
     * Batalkan pengajuan izin (khusus yang masih PENDING).
     */
    public function batalkan(Request $request, $id)
    {
        $user = $request->user();

        if (!in_array($user->role, ['siswa', 'guru', 'admin'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk membatalkan pengajuan izin.',
            ], 403);
        }

        return DB::transaction(function () use ($id, $user) {
            $permit = PerizinanSiswa::where('id', $id)->lockForUpdate()->firstOrFail();

            if ($user->role === 'siswa' && $permit->nisn !== $user->nisn_nip && $permit->nama !== $user->name) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda hanya dapat membatalkan pengajuan izin milik Anda sendiri.',
                ], 403);
            }

            if ($permit->status !== 'PENDING') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya permohonan berstatus PENDING yang dapat dibatalkan (status saat ini: ' . $permit->status . ').',
                    'data' => $permit,
                ], 409);
            }

            $permit->status = 'DIBATALKAN';
            $permit->save();

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan izin berhasil dibatalkan.',
                'data' => $permit,
            ]);
        });
    }

    /**
     * Statistik rekapitulasi izin.
     */
    public function stats(Request $request)
    {
        $user = $request->user();
        $baseQuery = PerizinanSiswa::query();

        if ($user->role === 'siswa') {
            $baseQuery->where(function ($q) use ($user) {
                $q->where('nisn', $user->nisn_nip)
                  ->orWhere('nama', $user->name);
            });
        }

        $allDisetujui = (clone $baseQuery)->where('status', 'DISETUJUI')->get();
        $terlambat = $allDisetujui->filter(fn (PerizinanSiswa $item) => $item->is_terlambat)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => (clone $baseQuery)->count(),
                'disetujui' => $allDisetujui->count(),
                'ditolak' => (clone $baseQuery)->where('status', 'DITOLAK')->count(),
                'selesai' => (clone $baseQuery)->where('status', 'SELESAI')->count(),
                'pending' => (clone $baseQuery)->where('status', 'PENDING')->count(),
                'terlambat' => $terlambat,
            ],
        ]);
    }
}
