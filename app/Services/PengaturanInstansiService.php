<?php

namespace App\Services;

use App\Models\PengaturanInstansi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PengaturanInstansiService
{
    public function get(): PengaturanInstansi
    {
        $pengaturan = PengaturanInstansi::query()->first();

        if ($pengaturan) {
            return $pengaturan;
        }

        return PengaturanInstansi::query()->create([
            'nama_instansi' => 'KEMENTERIAN HUKUM REPUBLIK INDONESIA',
            'sub_instansi' => 'KANTOR WILAYAH LAMPUNG',
            'alamat' => 'Jl. R.W. Monginsidi No. 184, Teluk Betung Utara, Bandar Lampung 35215',
            'kontak' => 'Telepon (0721) 474813 | Laman: lampung.kemenkum.go.id',
            'kota_instansi' => 'Bandar Lampung',
            'ukuran_kertas' => 'A4',
            'kode_wilayah' => 'W.9',
            'font_dokumen' => 'Arial',
            'format_nomor_default' => '{{kode_wilayah}}-{{kode_surat}}-{{nomor_urut}}',
            'nama_penandatangan' => '[Nama Kepala Kantor Wilayah]',
            'nip_penandatangan' => '[NIP Kepala Kantor Wilayah]',
            'jabatan_penandatangan' => 'Kepala Kantor Wilayah',
            'mode_ttd' => PengaturanInstansi::MODE_TTD_MANUAL,
            'wajib_persetujuan_admin' => true,
        ]);
    }

    public function update(
        array $data,
        ?UploadedFile $logoFile = null,
        bool $hapusLogo = false,
        ?UploadedFile $ttdFile = null,
        bool $hapusTtd = false
    ): PengaturanInstansi {
        $pengaturan = $this->get();

        if ($hapusLogo && $pengaturan->logo) {
            Storage::disk('public')->delete($pengaturan->logo);
            $data['logo'] = null;
        }

        if ($logoFile) {
            if ($pengaturan->logo) {
                Storage::disk('public')->delete($pengaturan->logo);
            }
            $data['logo'] = $logoFile->store('logos', 'public');
        }

        if ($hapusTtd && $pengaturan->gambar_ttd) {
            Storage::disk('public')->delete($pengaturan->gambar_ttd);
            $data['gambar_ttd'] = null;
        }

        if ($ttdFile) {
            if ($pengaturan->gambar_ttd) {
                Storage::disk('public')->delete($pengaturan->gambar_ttd);
            }
            $data['gambar_ttd'] = $ttdFile->store('ttd', 'public');
        }

        $pengaturan->update($data);

        return $pengaturan->fresh();
    }
}
