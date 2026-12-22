<?php

namespace App\Services;

use App\Models\RiwayatSurat;
use App\Models\User;
use Illuminate\Support\Facades\DB;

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
        $riwayat->loadMissing(['template']);
        $instansi = $this->instansiService->get();

        return DB::transaction(function () use ($riwayat, $approver, $instansi, $manualNomorSurat, $catatan) {
            $nomorUrut = $riwayat->nomor_urut;
            $nomorSurat = $riwayat->nomor_surat;
            $kodeSurat = $riwayat->kode_surat;

            if ($riwayat->isPending() || $nomorUrut === 0 || str_starts_with($nomorSurat, 'DRAFT-') || str_starts_with($nomorSurat, 'PENGAJUAN-')) {
                $generated = $this->nomorSuratService->generatePreview($riwayat->template, $instansi, $riwayat->tanggal_surat);
                $nomorUrut = $generated['nomor_urut'];
                $nomorSurat = $generated['nomor_surat'];
                // Kode template bisa diganti Admin setelah surat diajukan; samakan agar urutan nomor tidak ganda.
                $kodeSurat = strtoupper($riwayat->template->kode_surat);
            }

            if ($manualNomorSurat !== null && trim($manualNomorSurat) !== '') {
                $nomorSurat = trim($manualNomorSurat);
            }

            $bodyHtml = $this->generatorService->renderBodyHtml(
                $riwayat->template,
                $instansi,
                is_array($riwayat->data_input_json) ? $riwayat->data_input_json : [],
                $nomorSurat,
                $riwayat->tanggal_surat
            );

            $riwayat->update([
                'nomor_surat' => $nomorSurat,
                'nomor_urut' => $nomorUrut,
                'kode_surat' => $kodeSurat,
                'hasil_html' => $bodyHtml,
                'status_surat' => RiwayatSurat::STATUS_DISETUJUI,
                'disetujui_oleh' => $approver->id,
                'disetujui_pada' => now(),
                'catatan_persetujuan' => $catatan !== null && trim($catatan) !== '' ? trim($catatan) : null,
            ]);

            return $riwayat->fresh(['template', 'user', 'pegawai', 'penyetuju']);
        });
    }

    public function reject(RiwayatSurat $riwayat, User $approver, string $catatan): RiwayatSurat
    {
        $riwayat->update([
            'status_surat' => RiwayatSurat::STATUS_DITOLAK,
            'disetujui_oleh' => $approver->id,
            'disetujui_pada' => now(),
            'catatan_persetujuan' => trim($catatan),
        ]);

        return $riwayat->fresh(['template', 'user', 'pegawai', 'penyetuju']);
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
}
