<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_surat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 120)->index();
            $table->unsignedInteger('nomor_urut')->default(1);
            $table->string('kode_surat', 30)->index();
            $table->unsignedTinyInteger('bulan_surat');
            $table->unsignedSmallInteger('tahun_surat')->index();
            $table->foreignId('template_id')->constrained('template_surat')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $table->string('judul_ringkas', 200)->nullable();
            $table->json('data_input_json');
            $table->longText('hasil_html');
            $table->date('tanggal_surat')->index();
            $table->string('ukuran_kertas', 10)->default('A4');
            $table->string('status_surat', 30)->default('terbit')->index();
            $table->string('kode_verifikasi', 64)->nullable()->unique();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_surat');
    }
};
