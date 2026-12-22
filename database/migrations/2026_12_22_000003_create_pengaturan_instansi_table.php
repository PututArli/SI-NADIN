<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_instansi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi', 200);
            $table->string('sub_instansi', 200)->nullable();
            $table->text('alamat');
            $table->string('kontak', 255)->nullable();
            $table->string('kota_instansi', 100)->default('Jakarta');
            $table->string('logo', 255)->nullable();
            $table->string('ukuran_kertas', 10)->default('A4');
            $table->string('format_nomor_default', 120)->default('{{nomor_urut}}/{{kode_surat}}/{{bulan_romawi}}/{{tahun}}');
            $table->string('nama_penandatangan', 150);
            $table->string('nip_penandatangan', 50)->nullable();
            $table->string('jabatan_penandatangan', 150);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_instansi');
    }
};
