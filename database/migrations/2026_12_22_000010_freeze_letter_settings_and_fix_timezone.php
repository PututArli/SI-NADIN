<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const WAKTU = ['disetujui_pada', 'created_at', 'updated_at'];

    /** Kop dan DOCX selalu mencetak nama ini dalam huruf kapital; kalimat surat memakai penulisan biasa. */
    private const NAMA = [
        'nama_instansi' => ['KEMENTERIAN HUKUM REPUBLIK INDONESIA', 'Kementerian Hukum Republik Indonesia'],
        'sub_instansi' => ['KANTOR WILAYAH LAMPUNG', 'Kantor Wilayah Lampung'],
    ];

    public function up(): void
    {
        Schema::table('riwayat_surat', function (Blueprint $table): void {
            $table->json('pengaturan_terbit_json')->nullable()->after('hasil_html');
        });

        // Sebelum versi ini aplikasi menyimpan waktu dalam UTC walau APP_TIMEZONE berisi zona Indonesia.
        $this->geserWaktu(now()->getOffset());

        foreach (self::NAMA as $kolom => [$lama, $baru]) {
            $this->gantiNama($kolom, $lama, $baru);
        }
    }

    public function down(): void
    {
        foreach (self::NAMA as $kolom => [$lama, $baru]) {
            $this->gantiNama($kolom, $baru, $lama);
        }

        $this->geserWaktu(-now()->getOffset());

        Schema::table('riwayat_surat', function (Blueprint $table): void {
            $table->dropColumn('pengaturan_terbit_json');
        });
    }

    private function geserWaktu(int $detik): void
    {
        DB::table('riwayat_surat')->orderBy('id')->each(function (object $surat) use ($detik): void {
            $waktu = [];
            foreach (self::WAKTU as $kolom) {
                $waktu[$kolom] = $surat->{$kolom} ? Carbon::parse($surat->{$kolom})->addSeconds($detik)->toDateTimeString() : null;
            }
            DB::table('riwayat_surat')->where('id', $surat->id)->update($waktu);
        });
    }

    private function gantiNama(string $kolom, string $dari, string $ke): void
    {
        DB::table('pengaturan_instansi')->where($kolom, $dari)->update([$kolom => $ke]);
    }
};
