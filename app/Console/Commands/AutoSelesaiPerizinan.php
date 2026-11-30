<?php

namespace App\Console\Commands;

use App\Models\PerizinanSiswa;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AutoSelesaiPerizinan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'perizinan:auto-selesai {--force : Paksa penyelesaian izin DISETUJUI hari ini meskipun belum pukul 16:00 WIB}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menyelesaikan status izin keluar siswa yang masih DISETUJUI secara bersyarat pada pukul 16:00 WIB.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $now = Carbon::now(PerizinanSiswa::TIMEZONE);
        $today = $now->toDateString();
        $currentTime = $now->format('H:i');
        $isAfterClosingTime = $currentTime >= PerizinanSiswa::AUTO_CLOSE_TIME || (bool) $this->option('force');

        $updatedCount = DB::transaction(function () use ($today, $currentTime, $isAfterClosingTime) {
            $query = PerizinanSiswa::where('status', 'DISETUJUI');

            if ($isAfterClosingTime) {
                $query->whereDate('tanggal', '<=', $today);
            } else {
                // Sebelum pukul 16:00 tanpa --force, hanya selesaikan izin tertunggak dari hari-hari sebelumnya
                $query->whereDate('tanggal', '<', $today);
            }

            $permits = $query->lockForUpdate()->get();

            foreach ($permits as $permit) {
                $permit->status = 'SELESAI';
                $permit->jam_kembali_aktual = $permit->jam_kembali_aktual ?: $currentTime;
                $permit->is_bypass = true;
                $permit->dikonfirmasi_oleh = 'Sistem Otomatis (16:00 WIB)';
                $permit->catatan_bypass = 'Diselesaikan otomatis oleh sistem pada pukul ' . $currentTime . ' WIB karena melewati batas akhir jam operasional.';
                $permit->save();
            }

            return $permits->count();
        });

        $this->info("Selesai memproses {$updatedCount} data izin berstatus DISETUJUI menjadi SELESAI.");

        return self::SUCCESS;
    }
}
