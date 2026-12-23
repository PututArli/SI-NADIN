<?php

namespace App\Services;

use App\Models\RiwayatSurat;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PersetujuanSuratService
{
    public function __construct(
        private readonly NomorSuratService $nomorSuratService,
        private readonly PengaturanInstansiService $instansiService,
        private readonly SuratGeneratorService $generatorService
    ) {
    }

    public function approve(
        RiwayatSurat $riwayat,
        User $approver,
        ?string $manualNomorSurat = null,
        ?string $catatan = null
    ): RiwayatSurat {
        return DB::transaction(function () use ($riwayat, $approver, $manualNomorSurat, $catatan) {
            $this->nomorSuratService->kunciPenomoran();
            $surat = $this->ambilYangMenunggu($riwayat);
            $instansi = $this->instansiService->get();
            $template = $surat->template;
            $nomor = $this->nomorSuratService->tentukan($template, $instansi, $surat->tanggal_surat, $manualNomorSurat);

            $surat->update([
                'nomor_surat' => $nomor['nomor_surat'],
                'nomor_urut' => $nomor['nomor_urut'],
                // Kode template bisa diganti Admin setelah surat diajukan; samakan agar urutan nomor tidak ganda.
                'kode_surat' => strtoupper($template->kode_surat),
                'hasil_html' => $this->generatorService->renderBodyHtml(
                    $template,
                    $instansi,
                    is_array($surat->data_input_json) ? $surat->data_input_json : [],
                    $nomor['nomor_surat'],
                    $surat->tanggal_surat
                ),
                'pengaturan_terbit_json' => $this->generatorService->bekukanPengaturan($instansi, $template),
                'status_surat' => RiwayatSurat::STATUS_DISETUJUI,
                'disetujui_oleh' => $approver->id,
                'disetujui_pada' => now(),
                'catatan_persetujuan' => $catatan !== null && trim($catatan) !== '' ? trim($catatan) : null,
            ]);

            return $surat->fresh(['template', 'user', 'pegawai', 'penyetuju']);
        });
    }

    public function reject(RiwayatSurat $riwayat, User $approver, string $catatan): RiwayatSurat
    {
        return DB::transaction(function () use ($riwayat, $approver, $catatan) {
            $surat = $this->ambilYangMenunggu($riwayat);
            $surat->update([
                'status_surat' => RiwayatSurat::STATUS_DITOLAK,
                'disetujui_oleh' => $approver->id,
                'disetujui_pada' => now(),
                'catatan_persetujuan' => trim($catatan),
            ]);

            return $surat->fresh(['template', 'user', 'pegawai', 'penyetuju']);
        });
    }

    public function canExportOrPrint(RiwayatSurat $riwayat): bool
    {
        return $riwayat->isApproved();
    }

    public function pendingCount(): int
    {
        return RiwayatSurat::query()
            ->where('status_surat', RiwayatSurat::STATUS_MENUNGGU)
            ->count();
    }

    /** Status dibaca ulang setelah dikunci, karena Admin lain bisa memproses surat yang sama dari halaman lain. */
    private function ambilYangMenunggu(RiwayatSurat $riwayat): RiwayatSurat
    {
        $surat = RiwayatSurat::query()->with('template')->lockForUpdate()->findOrFail($riwayat->id);

        if (! $surat->isPending()) {
            throw ValidationException::withMessages([
                'status_surat' => 'Surat ini sudah diproses sebelumnya. Statusnya sekarang: ' . $surat->statusLabel() . '.',
            ]);
        }

        return $surat;
    }
}
