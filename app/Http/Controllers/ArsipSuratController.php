<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Services\ArsipSuratService;
use App\Services\EksporArsipService;
use App\Services\Export\DocxExportService;
use App\Services\Export\PdfExportService;
use App\Services\KabarSuratService;
use App\Services\NomorSuratService;
use App\Services\PersetujuanSuratService;
use App\Services\Security\SecurityAuditService;
use App\Services\SuratGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipSuratController extends Controller
{
    public function __construct(
        private readonly ArsipSuratService $arsipService,
        private readonly SuratGeneratorService $generatorService,
        private readonly PersetujuanSuratService $persetujuanService,
        private readonly NomorSuratService $nomorSuratService,
        private readonly PdfExportService $pdfExportService,
        private readonly DocxExportService $docxExportService,
        private readonly KabarSuratService $kabarService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function index(Request $request): View
    {
        $filters = $this->saringanArsip($request);

        return view('arsip.index', [
            'riwayatList' => $this->arsipService->paginate($request->user(), $filters),
            'templates' => TemplateSurat::query()->orderBy('nama_template')->get(),
            'filters' => $filters,
            'pendingCount' => $request->user()->isAdmin() ? $this->persetujuanService->pendingCount() : 0,
        ]);
    }

    public function ekspor(Request $request, EksporArsipService $eksporService): StreamedResponse
    {
        $query = $this->arsipService->query($request->user(), $this->saringanArsip($request));
        $this->auditService->record('arsip_exported', $request, ['objek' => $query->count() . ' surat']);

        return $eksporService->unduh($query);
    }

    public function show(Request $request, RiwayatSurat $riwayat): View|RedirectResponse
    {
        if (! $this->arsipService->canAccess($request->user(), $riwayat)) {
            abort(403, 'Anda tidak memiliki izin mengakses surat ini.');
        }

        if ($riwayat->isDraft()) {
            return redirect()->route('surat.edit', $riwayat);
        }

        $riwayat->load(['template', 'user', 'pegawai', 'penyetuju']);
        [$instansi, $templateNaskah] = $this->generatorService->pengaturanUntuk($riwayat);

        return view('arsip.show', [
            'riwayat' => $riwayat,
            'instansi' => $instansi,
            'fontNaskah' => $instansi->cssFontFamily($templateNaskah),
            'documentHtml' => $this->naskah($riwayat, $instansi, $templateNaskah),
            'canExportOrPrint' => $this->persetujuanService->canExportOrPrint($riwayat),
            'saranNomor' => $riwayat->isPending() && $request->user()->isAdmin()
                ? $this->nomorSuratService->generatePreview($riwayat->template, $instansi, $riwayat->tanggal_surat)['nomor_surat']
                : null,
        ]);
    }

    public function print(Request $request, RiwayatSurat $riwayat): View
    {
        $this->pastikanBisaDiunduh($request, $riwayat);
        $riwayat->load(['template', 'user', 'pegawai', 'penyetuju']);
        [$instansi, $templateNaskah] = $this->generatorService->pengaturanUntuk($riwayat);

        return view('surat.print', [
            'riwayat' => $riwayat,
            'fontNaskah' => $instansi->cssFontFamily($templateNaskah),
            'documentHtml' => $this->naskah($riwayat, $instansi, $templateNaskah),
        ]);
    }

    public function downloadPdf(Request $request, RiwayatSurat $riwayat): Response
    {
        $this->pastikanBisaDiunduh($request, $riwayat);

        return $this->pdfExportService->download($riwayat);
    }

    public function downloadDocx(Request $request, RiwayatSurat $riwayat): BinaryFileResponse
    {
        $this->pastikanBisaDiunduh($request, $riwayat);

        return $this->docxExportService->download($riwayat);
    }

    public function destroy(Request $request, RiwayatSurat $riwayat): RedirectResponse
    {
        $user = $request->user();

        if (! $this->arsipService->canAccess($user, $riwayat)) {
            $this->auditService->record('arsip_delete_denied', $request, ['riwayat_id' => $riwayat->id, 'objek' => $riwayat->nomor_surat]);
            abort(403, 'Anda tidak memiliki izin menghapus surat ini.');
        }

        if ($riwayat->isApproved() && ! $user->isAdmin()) {
            $this->auditService->record('arsip_approved_delete_blocked', $request, ['riwayat_id' => $riwayat->id, 'objek' => $riwayat->nomor_surat]);
            abort(403, 'Surat yang sudah terbit hanya bisa dihapus oleh Admin Tata Usaha.');
        }

        $draf = $riwayat->isDraft();
        $this->arsipService->delete($riwayat, $user);
        $this->kabarService->selesaikanPengajuan($riwayat);
        if (! $draf) {
            $this->auditService->record('arsip_deleted', $request, ['riwayat_id' => $riwayat->id, 'objek' => $riwayat->nomor_surat]);
        }

        return redirect()->route('arsip.index')->with('status', match (true) {
            $draf => 'Draf dihapus.',
            $user->isAdmin() => 'Surat ' . $riwayat->nomor_surat . ' dipindahkan ke Surat Terhapus. Buka menu Kelola untuk memulihkannya.',
            default => 'Surat ' . $riwayat->nomor_surat . ' dihapus. Hubungi Admin TU jika perlu dipulihkan.',
        });
    }

    /** @return array<string, string> */
    private function saringanArsip(Request $request): array
    {
        return [
            'search' => $this->saringan($request, 'search'),
            'template_id' => $this->saringan($request, 'template_id'),
            'status_surat' => $this->saringan($request, 'status_surat'),
            'tanggal_dari' => $this->saringanTanggal($request, 'tanggal_dari'),
            'tanggal_sampai' => $this->saringanTanggal($request, 'tanggal_sampai'),
        ];
    }

    private function pastikanBisaDiunduh(Request $request, RiwayatSurat $riwayat): void
    {
        if (! $this->arsipService->canAccess($request->user(), $riwayat)) {
            abort(403, 'Anda tidak memiliki izin membuka surat ini.');
        }

        if (! $this->persetujuanService->canExportOrPrint($riwayat)) {
            abort(403, 'Surat baru bisa dicetak dan diunduh setelah disetujui Tata Usaha.');
        }
    }

    private function naskah(RiwayatSurat $riwayat, $instansi, TemplateSurat $template): string
    {
        return $this->generatorService->composeFullDocumentHtml(
            $template,
            $instansi,
            (string) $riwayat->hasil_html,
            $riwayat->tanggal_surat,
            false,
            $riwayat
        );
    }
}
