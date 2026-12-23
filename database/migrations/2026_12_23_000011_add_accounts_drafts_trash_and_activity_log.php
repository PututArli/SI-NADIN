<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('status_aktif')->default(true)->after('role');
            $table->boolean('wajib_ganti_sandi')->default(false)->after('status_aktif');
            $table->timestamp('terakhir_masuk')->nullable()->after('wajib_ganti_sandi');
        });

        Schema::table('riwayat_surat', function (Blueprint $table): void {
            $table->softDeletes();
            $table->foreignId('dihapus_oleh')->nullable()->constrained('users')->nullOnDelete();
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->json('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('log_aktivitas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            // Nama disalin supaya catatan tetap terbaca setelah akunnya dihapus.
            $table->string('nama_pelaku', 150)->nullable();
            $table->string('peristiwa', 60)->index();
            $table->string('kelompok', 20)->index();
            $table->string('keterangan', 255)->nullable();
            $table->json('rincian')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('notifications');

        Schema::table('riwayat_surat', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('dihapus_oleh');
            $table->dropSoftDeletes();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['status_aktif', 'wajib_ganti_sandi', 'terakhir_masuk']);
        });
    }
};
