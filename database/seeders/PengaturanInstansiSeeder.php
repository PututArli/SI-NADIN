<?php

namespace Database\Seeders;

use App\Models\PengaturanInstansi;
use Illuminate\Database\Seeder;

class PengaturanInstansiSeeder extends Seeder
{
    public function run(): void
    {
        PengaturanInstansi::query()->updateOrCreate(
            ['id' => 1],
            [
                'nama_instansi' => 'KEMENTERIAN HUKUM REPUBLIK INDONESIA',
                'sub_instansi' => 'KANTOR WILAYAH LAMPUNG',
                'alamat' => 'Jl. R.W. Monginsidi No. 184, Teluk Betung Utara, Bandar Lampung 35215',
                'kontak' => 'Telepon (0721) 474813 | Laman: lampung.kemenkum.go.id',
                'kota_instansi' => 'Bandar Lampung',
                'logo' => 'instansi/pengayoman.png',
                'ukuran_kertas' => 'A4',
                'kode_wilayah' => 'W.9',
                'font_dokumen' => 'Arial',
                'format_nomor_default' => '{{kode_wilayah}}-{{kode_surat}}-{{nomor_urut}}',
                'nama_penandatangan' => '[Nama Kepala Kantor Wilayah]',
                'nip_penandatangan' => '[NIP Kepala Kantor Wilayah]',
                'jabatan_penandatangan' => 'Kepala Kantor Wilayah',
                'mode_ttd' => PengaturanInstansi::MODE_TTD_MANUAL,
                'wajib_persetujuan_admin' => true,
            ]
        );
    }
}
