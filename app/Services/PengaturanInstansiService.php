<?php

namespace App\Services;

use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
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
            'nama_instansi' => 'Kementerian Hukum Republik Indonesia',
            'sub_instansi' => 'Kantor Wilayah Lampung',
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

        $berkasLama = $pengaturan->only(['logo', 'gambar_ttd']);

        if ($hapusLogo) {
            $data['logo'] = null;
        }

        if ($logoFile) {
            $data['logo'] = $logoFile->store('logos', 'public');
        }

        if ($hapusTtd) {
            $data['gambar_ttd'] = null;
        }

        if ($ttdFile) {
            $data['gambar_ttd'] = $ttdFile->store('ttd', 'public');
        }

        $pengaturan->update($data);

        foreach ($berkasLama as $kolom => $berkas) {
            if ($berkas && $berkas !== $pengaturan->{$kolom} && ! $this->dipakaiSuratTerbit($kolom, $berkas)) {
                Storage::disk('public')->delete($berkas);
            }
        }

        return $pengaturan->fresh();
    }

    /** Logo dan gambar tanda tangan lama tetap disimpan selama masih tercetak di surat yang sudah terbit. */
    private function dipakaiSuratTerbit(string $kolom, string $berkas): bool
    {
        return RiwayatSurat::withTrashed()->where('pengaturan_terbit_json->instansi->' . $kolom, $berkas)->exists();
    }
}
