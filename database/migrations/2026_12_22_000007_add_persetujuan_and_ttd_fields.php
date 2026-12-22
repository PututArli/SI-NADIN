<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_instansi', function (Blueprint $table) {
            $table->string('gambar_ttd', 255)->nullable()->after('jabatan_penandatangan');
            $table->string('mode_ttd', 30)->default('elektronik')->after('gambar_ttd');
            $table->boolean('wajib_persetujuan_admin')->default(true)->after('mode_ttd');
        });

        Schema::table('riwayat_surat', function (Blueprint $table) {
            $table->foreignId('disetujui_oleh')->nullable()->after('status_surat')->constrained('users')->nullOnDelete();
            $table->timestamp('disetujui_pada')->nullable()->after('disetujui_oleh');
            $table->text('catatan_persetujuan')->nullable()->after('disetujui_pada');
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_surat', function (Blueprint $table) {
            $table->dropConstrainedForeignId('disetujui_oleh');
            $table->dropColumn(['disetujui_pada', 'catatan_persetujuan']);
        });

        Schema::table('pengaturan_instansi', function (Blueprint $table) {
            $table->dropColumn(['gambar_ttd', 'mode_ttd', 'wajib_persetujuan_admin']);
        });
    }
};
