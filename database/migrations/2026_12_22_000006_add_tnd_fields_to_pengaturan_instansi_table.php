<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan_instansi', function (Blueprint $table) {
            $table->string('kode_wilayah', 30)->default('W.9')->after('ukuran_kertas');
            $table->string('font_dokumen', 40)->default('Arial')->after('kode_wilayah');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan_instansi', function (Blueprint $table) {
            $table->dropColumn(['kode_wilayah', 'font_dokumen']);
        });
    }
};
