<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_surat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_surat', 30)->unique();
            $table->string('nama_template', 180);
            $table->string('kategori', 80);
            $table->text('deskripsi')->nullable();
            $table->longText('isi_template_html');
            $table->json('skema_form_json');
            $table->string('format_nomor_override', 120)->nullable();
            $table->string('ukuran_kertas_override', 10)->nullable();
            $table->boolean('tampilkan_kop')->default(true);
            $table->boolean('tampilkan_ttd')->default(true);
            $table->boolean('status_aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_surat');
    }
};
