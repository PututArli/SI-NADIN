<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatSurat;
use App\Services\PersetujuanSuratService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PersetujuanController extends Controller
{
    public function __construct(
        private readonly PersetujuanSuratService $persetujuanService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function approve(Request $request, RiwayatSurat $riwayat): RedirectResponse
    {
        if ($riwayat->isApproved()) {
            return redirect()
                ->route('arsip.show', $riwayat)
                ->with('error', 'Surat yang sudah disetujui dan diterbitkan tidak dapat diubah ulang.');
        }

        $validated = $request->validate([
            'nomor_surat_manual' => ['nullable', 'string', 'max:120'],
            'catatan_persetujuan' => ['nullable', 'string', 'max:1000'],
        ]);

        $approved = $this->persetujuanService->approve(
            $riwayat,
            $request->user(),
            $validated['nomor_surat_manual'] ?? null,
            $validated['catatan_persetujuan'] ?? null
        );

        $this->auditService->record('surat_approved', $request, [
            'riwayat_id' => $approved->id,
            'nomor_surat' => $approved->nomor_surat,
        ]);

        return redirect()
            ->route('arsip.show', $approved)
            ->with('status', 'Surat disetujui dan resmi diterbitkan dengan nomor ' . $approved->nomor_surat . '.');
    }

    public function reject(Request $request, RiwayatSurat $riwayat): RedirectResponse
    {
        if ($riwayat->isApproved()) {
            return redirect()
                ->route('arsip.show', $riwayat)
                ->with('error', 'Surat yang sudah disetujui dan diterbitkan tidak dapat ditolak.');
        }

        $validated = $request->validate([
            'catatan_persetujuan' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_persetujuan.required' => 'Alasan penolakan wajib diisi agar pegawai dapat memperbaiki pengajuan.',
        ]);

        $rejected = $this->persetujuanService->reject(
            $riwayat,
            $request->user(),
            $validated['catatan_persetujuan']
        );

        $this->auditService->record('surat_rejected', $request, [
            'riwayat_id' => $rejected->id,
            'catatan' => $rejected->catatan_persetujuan,
        ]);

        return redirect()
            ->route('arsip.show', $rejected)
            ->with('status', 'Pengajuan surat ditolak dan catatan perbaikan telah disimpan.');
    }
}
