<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('template_surat', function (Blueprint $table) {
            $table->string('jenis_naskah', 20)->default('umum')->after('kategori');
        });

        // Permenkum Nomor 3 Tahun 2025 hanya mengenal "Surat Tugas" dan "Surat Perintah".
        DB::table('template_surat')
            ->where('nama_template', 'Surat Perintah Tugas (SPT)')
            ->update(['nama_template' => 'Surat Tugas']);
    }

    public function down(): void
    {
        DB::table('template_surat')
            ->where('nama_template', 'Surat Tugas')
            ->update(['nama_template' => 'Surat Perintah Tugas (SPT)']);

        Schema::table('template_surat', function (Blueprint $table) {
            $table->dropColumn('jenis_naskah');
        });
    }
};
