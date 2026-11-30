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
            $table->boolean('is_bypass')->default(false)->after('catatan_guru');
            $table->string('dikonfirmasi_oleh')->nullable()->after('is_bypass');
            $table->text('catatan_bypass')->nullable()->after('dikonfirmasi_oleh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perizinan_siswa', function (Blueprint $table) {
            $table->dropColumn(['is_bypass', 'dikonfirmasi_oleh', 'catatan_bypass']);
        });
    }
};
