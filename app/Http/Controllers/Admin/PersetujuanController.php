<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatSurat;
use App\Services\KabarSuratService;
use App\Services\PersetujuanSuratService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PersetujuanController extends Controller
{
    public function __construct(
        private readonly PersetujuanSuratService $persetujuanService,
        private readonly KabarSuratService $kabarService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function approve(Request $request, RiwayatSurat $riwayat): RedirectResponse
    {
        if (! $riwayat->isPending()) {
            return $this->sudahDiproses($riwayat);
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
        $this->kabarService->keputusan($approved);
        $this->auditService->record('surat_approved', $request, ['riwayat_id' => $approved->id, 'objek' => $approved->nomor_surat]);

        return redirect()
            ->route('arsip.show', $approved)
            ->with('status', 'Surat terbit dengan nomor ' . $approved->nomor_surat . '.');
    }

    public function reject(Request $request, RiwayatSurat $riwayat): RedirectResponse
    {
        if (! $riwayat->isPending()) {
            return $this->sudahDiproses($riwayat);
        }

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Tulis alasan penolakan supaya pegawai tahu apa yang harus diperbaiki.',
        ], ['alasan_penolakan' => 'alasan penolakan']);

        $rejected = $this->persetujuanService->reject($riwayat, $request->user(), $validated['alasan_penolakan']);
        $this->kabarService->keputusan($rejected);
        $this->auditService->record('surat_rejected', $request, [
            'riwayat_id' => $rejected->id,
            'objek' => $rejected->nomor_surat . ': ' . $rejected->catatan_persetujuan,
        ]);

        return redirect()
            ->route('arsip.show', $rejected)
            ->with('status', 'Pengajuan ditolak. ' . $rejected->user->name . ' mendapat notifikasi berisi alasannya.');
    }

    private function sudahDiproses(RiwayatSurat $riwayat): RedirectResponse
    {
        return redirect()
            ->route('arsip.show', $riwayat)
            ->with('error', 'Surat ini sudah diproses sebelumnya. Statusnya sekarang: ' . $riwayat->statusLabel() . '.');
    }
}
