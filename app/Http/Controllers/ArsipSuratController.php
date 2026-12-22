<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Services\ArsipSuratService;
use App\Services\Export\DocxExportService;
use App\Services\Export\PdfExportService;
use App\Services\NomorSuratService;
use App\Services\PengaturanInstansiService;
use App\Services\PersetujuanSuratService;
use App\Services\Security\SecurityAuditService;
use App\Services\SuratGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ArsipSuratController extends Controller
{
    public function __construct(
        private readonly ArsipSuratService $arsipService,
        private readonly PengaturanInstansiService $instansiService,
        private readonly SuratGeneratorService $generatorService,
        private readonly PersetujuanSuratService $persetujuanService,
        private readonly NomorSuratService $nomorSuratService,
        private readonly PdfExportService $pdfExportService,
        private readonly DocxExportService $docxExportService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'template_id' => $request->input('template_id'),
            'status_surat' => $request->string('status_surat')->toString(),
            'tanggal_dari' => $request->string('tanggal_dari')->toString(),
            'tanggal_sampai' => $request->string('tanggal_sampai')->toString(),
        ];

        return view('arsip.index', [
            'riwayatList' => $this->arsipService->paginate($request->user(), $filters),
            'templates' => TemplateSurat::query()->orderBy('nama_template')->get(),
            'filters' => $filters,
            'pendingCount' => $request->user()->isAdmin() ? $this->persetujuanService->pendingCount() : 0,
        ]);
    }

    public function show(Request $request, RiwayatSurat $riwayat): View
    {
        if (! $this->arsipService->canAccess($request->user(), $riwayat)) {
            abort(403, 'Anda tidak memiliki izin mengakses surat ini.');
        }

        $riwayat->load(['template', 'user', 'pegawai', 'penyetuju']);
        $instansi = $this->instansiService->get();
        $documentHtml = $this->generatorService->composeFullDocumentHtml(
            $riwayat->template,
            $instansi,
            (string) $riwayat->hasil_html,
            $riwayat->tanggal_surat,
            false,
            $riwayat
        );

        $saranNomor = null;
        if ($riwayat->isPending() && $request->user()->isAdmin()) {
            $preview = $this->nomorSuratService->generatePreview($riwayat->template, $instansi, $riwayat->tanggal_surat);
            $saranNomor = $preview['nomor_surat'];
        }

        return view('arsip.show', [
            'riwayat' => $riwayat,
            'instansi' => $instansi,
            'documentHtml' => $documentHtml,
            'canExportOrPrint' => $this->persetujuanService->canExportOrPrint($riwayat),
            'saranNomor' => $saranNomor,
        ]);
    }

    public function print(Request $request, RiwayatSurat $riwayat): View
    {
        if (! $this->arsipService->canAccess($request->user(), $riwayat)) {
            abort(403, 'Anda tidak memiliki izin mencetak surat ini.');
        }

        if (! $this->persetujuanService->canExportOrPrint($riwayat)) {
            abort(403, 'Surat harus disetujui Tata Usaha sebelum dicetak.');
        }

        $riwayat->load(['template', 'user', 'pegawai', 'penyetuju']);
        $instansi = $this->instansiService->get();
        $documentHtml = $this->generatorService->composeFullDocumentHtml(
            $riwayat->template,
            $instansi,
            (string) $riwayat->hasil_html,
            $riwayat->tanggal_surat,
            false,
            $riwayat
        );

        return view('surat.print', [
            'riwayat' => $riwayat,
            'instansi' => $instansi,
            'documentHtml' => $documentHtml,
        ]);
    }

    public function downloadPdf(Request $request, RiwayatSurat $riwayat): Response
    {
        if (! $this->arsipService->canAccess($request->user(), $riwayat)) {
            abort(403, 'Anda tidak memiliki izin mengunduh surat ini.');
        }

        if (! $this->persetujuanService->canExportOrPrint($riwayat)) {
            abort(403, 'Surat harus disetujui Tata Usaha sebelum diunduh.');
        }

        return $this->pdfExportService->download($riwayat);
    }

    public function downloadDocx(Request $request, RiwayatSurat $riwayat): BinaryFileResponse
    {
        if (! $this->arsipService->canAccess($request->user(), $riwayat)) {
            abort(403, 'Anda tidak memiliki izin mengunduh surat ini.');
        }

        if (! $this->persetujuanService->canExportOrPrint($riwayat)) {
            abort(403, 'Surat harus disetujui Tata Usaha sebelum diunduh.');
        }

        return $this->docxExportService->download($riwayat);
    }

    public function destroy(Request $request, RiwayatSurat $riwayat): RedirectResponse
    {
        if (! $this->arsipService->canAccess($request->user(), $riwayat)) {
            $this->auditService->record('arsip_delete_denied', $request, ['riwayat_id' => $riwayat->id]);
            abort(403, 'Anda tidak memiliki izin menghapus arsip surat ini.');
        }

        if ($riwayat->isApproved() && ! $request->user()->isAdmin()) {
            $this->auditService->record('arsip_approved_delete_blocked', $request, [
                'riwayat_id' => $riwayat->id,
                'nomor_surat' => $riwayat->nomor_surat,
            ]);
            abort(403, 'Surat resmi yang sudah disetujui dan diterbitkan hanya dapat dihapus oleh Administrator Tata Usaha.');
        }

        $this->auditService->record('arsip_deleted', $request, [
            'riwayat_id' => $riwayat->id,
            'nomor_surat' => $riwayat->nomor_surat,
        ]);

        $this->arsipService->delete($riwayat);

        return redirect()
            ->route('arsip.index')
            ->with('status', 'Arsip surat berhasil dihapus.');
    }
}
