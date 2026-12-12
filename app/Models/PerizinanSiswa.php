<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PerizinanSiswa extends Model
{
    use HasFactory;

    public const TIMEZONE = 'Asia/Jakarta';
    public const OPERATIONAL_START = '07:00';
    public const OPERATIONAL_END = '15:30';
    public const AUTO_CLOSE_TIME = '16:00';

    protected $table = 'perizinan_siswa';

    protected $fillable = [
        'nama',
        'nisn',
        'kelas',
        'tanggal',
        'jam_keluar',
        'jam_kembali',
        'jam_kembali_aktual',
        'alasan',
        'keterangan',
        'status',
        'guru_piket',
        'catatan_guru',
        'is_bypass',
        'dikonfirmasi_oleh',
        'catatan_bypass',
        'sudah_di_gerbang',
        'tujuan_lapor_gerbang',
        'waktu_lapor_gerbang',
        'pesan_gerbang',
    ];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'is_bypass' => 'boolean',
        'sudah_di_gerbang' => 'boolean',
    ];

    protected $appends = [
        'is_terlambat',
    ];

    /**
     * Menentukan apakah izin yang masih DISETUJUI sudah melewati batas perkiraan jam kembali.
     */
    public function getIsTerlambatAttribute(): bool
    {
        if ($this->status !== 'DISETUJUI' || empty($this->tanggal) || empty($this->jam_kembali)) {
            return false;
        }

        try {
            $dateStr = $this->tanggal instanceof CarbonInterface
                ? $this->tanggal->format('Y-m-d')
                : substr((string) $this->tanggal, 0, 10);

            $deadline = Carbon::createFromFormat('Y-m-d H:i', "{$dateStr} {$this->jam_kembali}", self::TIMEZONE);

            return Carbon::now(self::TIMEZONE)->greaterThan($deadline);
        } catch (\Throwable) {
            return false;
        }
    }
}
