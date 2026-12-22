<?php

namespace App\Services\Export;

use App\Models\RiwayatSurat;
use App\Services\PengaturanInstansiService;
use App\Services\SuratGeneratorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class PdfExportService
{
    public function __construct(
        private readonly PengaturanInstansiService $instansiService,
        private readonly SuratGeneratorService $generatorService
    ) {
    }

    public function download(RiwayatSurat $riwayat): Response
    {
        $riwayat->loadMissing(['template', 'pegawai', 'user']);
        $instansi = $this->instansiService->get();
        $template = $riwayat->template;
        $ukuranKertas = $this->generatorService->resolvePaperSize($template, $instansi, $riwayat->ukuran_kertas);

        $documentHtml = $this->generatorService->composeFullDocumentHtml(
            $template,
            $instansi,
            (string) $riwayat->hasil_html,
            $riwayat->tanggal_surat,
            true,
            $riwayat
        );

        $paper = $ukuranKertas === 'F4'
            ? [0, 0, 609.45, 935.43]
            : [0, 0, 595.28, 841.89];

        $pdf = Pdf::loadView('surat.pdf', [
            'documentHtml' => $documentHtml,
            'ukuranKertas' => $ukuranKertas,
            'judulDokumen' => $riwayat->judul_ringkas ?: $template->nama_template,
            'fontFamily' => $instansi->pdfFontFamily(),
        ])->setPaper($paper, 'portrait');

        $filename = $this->buildFilename($riwayat, 'pdf');

        return $pdf->download($filename);
    }

    public function buildFilename(RiwayatSurat $riwayat, string $extension): string
    {
        $slugNomor = Str::slug((string) $riwayat->nomor_surat, '-');
        $slugTemplate = Str::slug((string) ($riwayat->template->nama_template ?? 'surat'), '-');

        return trim($slugTemplate . '-' . $slugNomor, '-') . '.' . $extension;
    }
}
