<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatSurat;
use App\Services\ArsipSuratService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuratTerhapusController extends Controller
{
    public function __construct(
        private readonly ArsipSuratService $arsipService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function index(Request $request): View
    {
        $search = $this->saringan($request, 'search');

        return view('admin.terhapus.index', [
            'daftar' => $this->arsipService->terhapus($search),
            'search' => $search,
        ]);
    }

    public function pulihkan(Request $request, int $surat): RedirectResponse
    {
        $riwayat = RiwayatSurat::onlyTrashed()->findOrFail($surat);
        $this->arsipService->pulihkan($riwayat);
        $this->auditService->record('arsip_restored', $request, ['riwayat_id' => $riwayat->id, 'objek' => $riwayat->nomor_surat]);

        return redirect()
            ->route('admin.terhapus.index')
            ->with('status', 'Surat ' . $riwayat->nomor_surat . ' kembali ke arsip.');
    }

    public function destroy(Request $request, int $surat): RedirectResponse
    {
        $riwayat = RiwayatSurat::onlyTrashed()->findOrFail($surat);
        $riwayat->forceDelete();
        $this->auditService->record('arsip_purged', $request, ['riwayat_id' => $riwayat->id, 'objek' => $riwayat->nomor_surat]);

        return redirect()
            ->route('admin.terhapus.index')
            ->with('status', 'Surat ' . $riwayat->nomor_surat . ' dihapus selamanya.');
    }
}
