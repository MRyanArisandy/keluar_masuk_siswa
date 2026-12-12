<?php

namespace Tests\Feature;

use App\Models\PerizinanSiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PerizinanSecurityFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $siswa;
    private User $guru;
    private User $satpam;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->siswa = User::factory()->create([
            'name' => 'Andi Saputra',
            'nisn_nip' => '0076543210',
            'role' => 'siswa',
            'kelas' => 'XII RPL',
            'password' => Hash::make('123456'),
        ]);

        $this->guru = User::factory()->create([
            'name' => 'Drs. Bambang Haryono',
            'nisn_nip' => '19850115201001',
            'role' => 'guru',
            'kelas' => null,
            'password' => Hash::make('123456'),
        ]);

        $this->satpam = User::factory()->create([
            'name' => 'Hendra Wijaya',
            'nisn_nip' => '19880410201501',
            'role' => 'satpam',
            'kelas' => null,
            'password' => Hash::make('123456'),
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Administrator',
            'nisn_nip' => '19790101200501',
            'role' => 'admin',
            'kelas' => null,
            'password' => Hash::make('123456'),
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_single_login_nisn_nip_redirects_automatically_by_database_role(): void
    {
        $this->postJson('/api/login', ['nisn_nip' => '0076543210', 'password' => '123456'])
            ->assertOk()
            ->assertJsonPath('redirect_dashboard', 'siswa')
            ->assertJsonPath('user.role', 'siswa');

        $this->postJson('/api/login', ['nisn_nip' => '19850115201001', 'password' => '123456'])
            ->assertOk()
            ->assertJsonPath('redirect_dashboard', 'guru');

        $this->postJson('/api/login', ['nisn_nip' => '19880410201501', 'password' => '123456'])
            ->assertOk()
            ->assertJsonPath('redirect_dashboard', 'satpam');

        $this->postJson('/api/login', ['nisn_nip' => '19790101200501', 'password' => '123456'])
            ->assertOk()
            ->assertJsonPath('redirect_dashboard', 'admin');

        $this->postJson('/api/login', ['nisn_nip' => '0076543210', 'password' => 'salah'])
            ->assertStatus(401);
    }

    public function test_welcome_view_uses_single_login_and_removes_student_self_confirmation(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Pilih Jenis Login');
        $response->assertDontSee('tab-siswa-konfirmasi');
        $response->assertDontSee('Konfirmasi Saya Sudah Kembali');
        $response->assertSee('min="07:00"', false);
        $response->assertSee('max="15:30"', false);
        $response->assertSee('TERLAMBAT');
    }

    public function test_student_cannot_submit_duplicate_permit_when_pending_or_disetujui(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 9, 0, 0, 'Asia/Jakarta'));

        PerizinanSiswa::create([
            'nama' => $this->siswa->name,
            'nisn' => $this->siswa->nisn_nip,
            'kelas' => $this->siswa->kelas,
            'tanggal' => '2026-11-30',
            'jam_keluar' => '09:15',
            'jam_kembali' => '11:00',
            'alasan' => 'Keperluan Keluarga',
            'status' => 'PENDING',
        ]);

        $this->actingAs($this->siswa)->postJson('/api/perizinan', [
            'tanggal' => '2026-11-30',
            'jam_keluar' => '10:00',
            'jam_kembali' => '12:00',
            'alasan' => 'Keperluan Berobat',
        ])->assertStatus(422)
          ->assertJsonPath('active_permit.status', 'PENDING');

        PerizinanSiswa::where('nisn', $this->siswa->nisn_nip)->update(['status' => 'DISETUJUI']);

        $this->actingAs($this->siswa)->postJson('/api/perizinan', [
            'tanggal' => '2026-11-30',
            'jam_keluar' => '10:00',
            'jam_kembali' => '12:00',
            'alasan' => 'Keperluan Berobat',
        ])->assertStatus(422)
          ->assertJsonPath('active_permit.status', 'DISETUJUI');
    }

    public function test_operational_hours_and_after_jam_keluar_validation(): void
    {
        // Di luar jam operasional (15:45 WIB)
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 15, 45, 0, 'Asia/Jakarta'));
        $this->actingAs($this->siswa)->postJson('/api/perizinan', [
            'tanggal' => '2026-11-30',
            'jam_keluar' => '10:00',
            'jam_kembali' => '11:00',
            'alasan' => 'Keperluan Keluarga',
        ])->assertStatus(422);

        // Dalam jam operasional (10:00 WIB) namun jam_kembali <= jam_keluar
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 10, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->siswa)->postJson('/api/perizinan', [
            'tanggal' => '2026-11-30',
            'jam_keluar' => '10:30',
            'jam_kembali' => '10:00',
            'alasan' => 'Keperluan Keluarga',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['jam_kembali']);

        // Input valid dalam jam operasional
        $this->actingAs($this->siswa)->postJson('/api/perizinan', [
            'tanggal' => '2026-11-30',
            'jam_keluar' => '10:30',
            'jam_kembali' => '12:00',
            'alasan' => 'Keperluan Keluarga',
        ])->assertStatus(201)
          ->assertJsonPath('data.status', 'PENDING');
    }

    public function test_konfirmasi_kembali_restricted_to_guru_or_satpam_with_bypass_support(): void
    {
        $permit = PerizinanSiswa::create([
            'nama' => $this->siswa->name,
            'nisn' => $this->siswa->nisn_nip,
            'kelas' => $this->siswa->kelas,
            'tanggal' => '2026-11-30',
            'jam_keluar' => '09:00',
            'jam_kembali' => '11:00',
            'alasan' => 'Keperluan Berobat',
            'status' => 'DISETUJUI',
        ]);

        // Siswa dilarang menekan konfirmasi kembali
        $this->actingAs($this->siswa)
            ->patchJson("/api/perizinan/{$permit->id}/konfirmasi")
            ->assertStatus(403);

        // Bypass manual wajib menyertakan alasan
        $this->actingAs($this->satpam)
            ->patchJson("/api/perizinan/{$permit->id}/konfirmasi", [
                'is_bypass' => true,
                'jam_kembali_aktual' => '11:20',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['catatan_bypass']);

        // Satpam Gerbang berhasil melakukan bypass manual
        $this->actingAs($this->satpam)
            ->patchJson("/api/perizinan/{$permit->id}/konfirmasi", [
                'is_bypass' => true,
                'jam_kembali_aktual' => '11:20',
                'catatan_bypass' => 'Siswa langsung pulang bersama wali murid',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'SELESAI')
            ->assertJsonPath('data.is_bypass', true)
            ->assertJsonPath('data.jam_kembali_aktual', '11:20');

        // Konfirmasi ulang ditolak (409 Conflict)
        $this->actingAs($this->guru)
            ->patchJson("/api/perizinan/{$permit->id}/konfirmasi")
            ->assertStatus(409);
    }

    public function test_concurrent_approval_guard_prevents_double_processing(): void
    {
        $permit = PerizinanSiswa::create([
            'nama' => $this->siswa->name,
            'nisn' => $this->siswa->nisn_nip,
            'kelas' => $this->siswa->kelas,
            'tanggal' => '2026-11-30',
            'jam_keluar' => '09:00',
            'jam_kembali' => '11:00',
            'alasan' => 'Keperluan Berobat',
            'status' => 'PENDING',
        ]);

        $guru2 = User::factory()->create([
            'name' => 'Ibu Sri Wahyuni',
            'nisn_nip' => '19860115201002',
            'role' => 'guru',
            'password' => Hash::make('123456'),
        ]);

        $this->actingAs($this->guru)
            ->patchJson("/api/perizinan/{$permit->id}/status", ['status' => 'DISETUJUI'])
            ->assertOk()
            ->assertJsonPath('data.guru_piket', 'Drs. Bambang Haryono');

        // Guru Piket kedua mencoba memproses data yang sama -> ditolak 409
        $this->actingAs($guru2)
            ->patchJson("/api/perizinan/{$permit->id}/status", ['status' => 'DITOLAK'])
            ->assertStatus(409);

        $this->assertDatabaseHas('perizinan_siswa', [
            'id' => $permit->id,
            'status' => 'DISETUJUI',
            'guru_piket' => 'Drs. Bambang Haryono',
        ]);
    }

    public function test_scheduled_command_auto_selesai_runs_conditionally_at_1600(): void
    {
        $todayApproved = PerizinanSiswa::create([
            'nama' => 'Andi Saputra',
            'nisn' => '0076543210',
            'kelas' => 'XII RPL',
            'tanggal' => '2026-11-30',
            'jam_keluar' => '09:00',
            'jam_kembali' => '11:00',
            'alasan' => 'Keperluan Keluarga',
            'status' => 'DISETUJUI',
        ]);

        $todayPending = PerizinanSiswa::create([
            'nama' => 'Budi Santoso',
            'nisn' => '0076543211',
            'kelas' => 'X TKR',
            'tanggal' => '2026-11-30',
            'jam_keluar' => '13:00',
            'jam_kembali' => '14:30',
            'alasan' => 'Keperluan Pribadi',
            'status' => 'PENDING',
        ]);

        // Sebelum pukul 16:00 (misal 14:00 WIB) izin hari ini belum ditutup otomatis
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 14, 0, 0, 'Asia/Jakarta'));
        $this->artisan('perizinan:auto-selesai')->assertSuccessful();
        $this->assertEquals('DISETUJUI', $todayApproved->fresh()->status);

        // Tepat pukul 16:00 WIB izin DISETUJUI hari ini otomatis menjadi SELESAI, sedangkan PENDING tetap PENDING
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 16, 0, 0, 'Asia/Jakarta'));
        $this->artisan('perizinan:auto-selesai')->assertSuccessful();

        $todayApproved->refresh();
        $todayPending->refresh();

        $this->assertEquals('SELESAI', $todayApproved->status);
        $this->assertTrue($todayApproved->is_bypass);
        $this->assertEquals('16:00', $todayApproved->jam_kembali_aktual);
        $this->assertEquals('PENDING', $todayPending->status);
    }

    public function test_terlambat_detection_when_disetujui_passes_jam_kembali(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 30, 13, 0, 0, 'Asia/Jakarta'));

        $latePermit = PerizinanSiswa::create([
            'nama' => 'Andi Saputra',
            'nisn' => '0076543210',
            'kelas' => 'XII RPL',
            'tanggal' => '2026-11-30',
            'jam_keluar' => '09:00',
            'jam_kembali' => '11:30',
            'alasan' => 'Keperluan Keluarga',
            'status' => 'DISETUJUI',
        ]);

        $onTimePermit = PerizinanSiswa::create([
            'nama' => 'Siti Aisyah',
            'nisn' => '0076543212',
            'kelas' => 'XI TKJ',
            'tanggal' => '2026-11-30',
            'jam_keluar' => '12:00',
            'jam_kembali' => '14:30',
            'alasan' => 'Keperluan Berobat',
            'status' => 'DISETUJUI',
        ]);

        $this->assertTrue($latePermit->is_terlambat);
        $this->assertFalse($onTimePermit->is_terlambat);

        $this->actingAs($this->admin)
            ->getJson('/api/perizinan/stats')
            ->assertOk()
            ->assertJsonPath('data.terlambat', 1);
    }

    public function test_invalid_url_returns_404_and_dedicated_page_routes_work(): void
    {
        $this->get('/')->assertOk()->assertSee('view-landing');
        $this->get('/login')->assertOk()->assertSee('view-login');
        $this->get('/siswa/dashboard')->assertOk();
        $this->get('/admin/kelas')->assertOk();
        $this->get('/login/wkwkwk')->assertNotFound()->assertSee('404');
        $this->get('/admin/tidak-ada')->assertNotFound();
    }

    public function test_admin_restricted_from_permit_mutations_and_can_create_users_and_kelas(): void
    {
        $permit = PerizinanSiswa::create([
            'nama' => $this->siswa->name,
            'nisn' => $this->siswa->nisn_nip,
            'kelas' => $this->siswa->kelas,
            'tanggal' => '2026-11-30',
            'jam_keluar' => '09:00',
            'jam_kembali' => '11:00',
            'alasan' => 'Keperluan Keluarga',
            'status' => 'PENDING',
        ]);

        // Admin dilarang menyetujui, mengonfirmasi, atau mengajukan izin siswa
        $this->actingAs($this->admin)
            ->patchJson("/api/perizinan/{$permit->id}/status", ['status' => 'DISETUJUI'])
            ->assertStatus(403);

        $this->actingAs($this->admin)
            ->patchJson("/api/perizinan/{$permit->id}/konfirmasi")
            ->assertStatus(403);

        Carbon::setTestNow(Carbon::create(2026, 11, 30, 9, 0, 0, 'Asia/Jakarta'));
        $this->actingAs($this->admin)
            ->postJson('/api/perizinan', [
                'tanggal' => '2026-11-30',
                'jam_keluar' => '09:30',
                'jam_kembali' => '11:00',
                'alasan' => 'Keperluan Keluarga',
            ])
            ->assertStatus(403);

        // Admin dapat menambah kelas dan murid baru
        $this->actingAs($this->admin)
            ->postJson('/api/kelas', ['tingkat' => '10', 'jurusan' => 'DKV 1'])
            ->assertStatus(201)
            ->assertJsonPath('data.nama', 'X DKV 1');

        $this->actingAs($this->admin)
            ->postJson('/api/users', [
                'name' => 'Rina Kurniawati',
                'nisn_nip' => '0076543299',
                'role' => 'siswa',
                'kelas' => 'X DKV 1',
                'email' => 'rina@smkn1.sch.id',
                'password' => '123456',
            ])
            ->assertStatus(201)
            ->assertJsonPath('data.kelas', 'X DKV 1');
    }

    public function test_newest_permit_appears_first(): void
    {
        $older = PerizinanSiswa::create([
            'nama' => $this->siswa->name,
            'nisn' => $this->siswa->nisn_nip,
            'kelas' => $this->siswa->kelas,
            'tanggal' => '2026-11-30',
            'jam_keluar' => '13:00',
            'jam_kembali' => '14:00',
            'alasan' => 'Keperluan Pribadi',
            'status' => 'SELESAI',
        ]);

        $newer = PerizinanSiswa::create([
            'nama' => $this->siswa->name,
            'nisn' => $this->siswa->nisn_nip,
            'kelas' => $this->siswa->kelas,
            'tanggal' => '2026-11-30',
            'jam_keluar' => '09:00',
            'jam_kembali' => '10:00',
            'alasan' => 'Keperluan Keluarga',
            'status' => 'PENDING',
        ]);

        $this->actingAs($this->siswa)
            ->getJson('/api/perizinan')
            ->assertOk()
            ->assertJsonPath('data.0.id', $newer->id)
            ->assertJsonPath('data.1.id', $older->id);
    }

    public function test_student_can_notify_guru_or_satpam_when_waiting_at_gate(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 1, 11, 35, 0, 'Asia/Jakarta'));

        $permit = PerizinanSiswa::create([
            'nama' => $this->siswa->name,
            'nisn' => $this->siswa->nisn_nip,
            'kelas' => $this->siswa->kelas,
            'tanggal' => '2026-12-01',
            'jam_keluar' => '09:00',
            'jam_kembali' => '11:30',
            'alasan' => 'Keperluan Keluarga',
            'status' => 'DISETUJUI',
        ]);

        // Siswa mengirim pemberitahuan ke guru piket bahwa sudah di depan gerbang
        $this->actingAs($this->siswa)
            ->patchJson("/api/perizinan/{$permit->id}/lapor-gerbang", [
                'tujuan' => 'guru',
                'pesan' => 'Sudah di depan gerbang, satpam sedang ke kamar mandi.',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'DISETUJUI')
            ->assertJsonPath('data.sudah_di_gerbang', true)
            ->assertJsonPath('data.tujuan_lapor_gerbang', 'guru')
            ->assertJsonPath('data.waktu_lapor_gerbang', '11:35');

        // Guru atau satpam tetap tidak bisa dipalsukan oleh role non-siswa
        $this->actingAs($this->guru)
            ->patchJson("/api/perizinan/{$permit->id}/lapor-gerbang", [
                'tujuan' => 'guru',
            ])
            ->assertStatus(403);
    }
}
