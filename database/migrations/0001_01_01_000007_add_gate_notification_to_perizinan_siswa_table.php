<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('perizinan_siswa', function (Blueprint $table) {
            $table->boolean('sudah_di_gerbang')->default(false)->after('catatan_bypass');
            $table->enum('tujuan_lapor_gerbang', ['guru', 'satpam', 'keduanya'])->nullable()->after('sudah_di_gerbang');
            $table->string('waktu_lapor_gerbang', 10)->nullable()->after('tujuan_lapor_gerbang');
            $table->string('pesan_gerbang', 300)->nullable()->after('waktu_lapor_gerbang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perizinan_siswa', function (Blueprint $table) {
            $table->dropColumn([
                'sudah_di_gerbang',
                'tujuan_lapor_gerbang',
                'waktu_lapor_gerbang',
                'pesan_gerbang',
            ]);
        });
    }
};
