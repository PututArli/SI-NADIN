<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Kode lama => kode pada Lampiran Permenkumham Nomor 5 Tahun 2022.
    private const PADANAN = [
        'KP.04.01' => 'KP.04.02',
        'OT.01.01' => 'OT.01.02',
        'OT.01.02' => 'OT.04',
        'UM.01.03' => 'UM.01.01',
        'UM.01.02' => 'UM.01.01',
        'UM.02.01' => 'UM.01.01',
        'UM.01.04' => 'PR.05.05',
        'UM.02.02' => 'UM.01.01',
        'UM.01.05' => 'UM.01.01',
        'KP.05.02' => 'KP.08.05',
        'KP.05.01' => 'KP.09.04',
        'KP.02.01' => 'KP.08.01',
        'KP.02.02' => 'KP.12',
        'KP.02.03' => 'KP.08.03',
        'KP.05.03' => 'KP.05.02',
        'KP.02.04' => 'KP.12',
        'UM.04.01' => 'UM.01.01',
        'PB.02.01' => 'PB.04.01',
        'UM.04.02' => 'HH.01.02',
        'UM.04.03' => 'UM.01.01',
        'UM.04.04' => 'UM.03.07',
        'HK.01.01' => 'HH.04.05',
        'UM.04.05' => 'KP.05.02',
        'UM.04.06' => 'PR.05.05',
        'UM.04.07' => 'PR.05.05',
        'PP.01.01' => 'PP.04.02',
        'AHU.01.01' => 'AH.02',
        'KI.01.01' => 'KI.09',
        'HN.01.01' => 'HN.04.03',
    ];

    public function up(): void
    {
        // Beberapa naskah memakai kode klasifikasi yang sama, jadi kode tidak lagi unik.
        Schema::table('template_surat', function (Blueprint $table) {
            $table->dropUnique(['kode_surat']);
            $table->index('kode_surat');
        });

        // Dibaca sekali sebelum diubah, karena sebagian kode baru sama dengan kode lama template lain.
        // Surat yang sudah tersimpan di riwayat_surat tetap memakai nomor aslinya.
        foreach (DB::table('template_surat')->get(['id', 'kode_surat']) as $template) {
            if (isset(self::PADANAN[$template->kode_surat])) {
                DB::table('template_surat')
                    ->where('id', $template->id)
                    ->update(['kode_surat' => self::PADANAN[$template->kode_surat]]);
            }
        }
    }

    public function down(): void
    {
        // Kode lama tidak dapat dipulihkan karena beberapa template kini berbagi kode yang sama.
        Schema::table('template_surat', function (Blueprint $table) {
            $table->dropIndex(['kode_surat']);
        });
    }
};
