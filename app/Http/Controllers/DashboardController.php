<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Services\PengaturanInstansiService;
use App\Services\PersetujuanSuratService;
use App\Services\TemplateSuratService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly TemplateSuratService $templateService,
        private readonly PengaturanInstansiService $instansiService,
        private readonly PersetujuanSuratService $persetujuanService
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $instansi = $this->instansiService->get();
        $templateAktif = $this->templateService->catalogForUser();

        $riwayatQuery = RiwayatSurat::query()
            ->with(['template', 'user', 'pegawai'])
            ->terlihatOleh($user)
            ->where('status_surat', '!=', RiwayatSurat::STATUS_DRAF);

        $totalSurat = (clone $riwayatQuery)->count();
        $suratBulanIni = (clone $riwayatQuery)
            ->where('bulan_surat', (int) now()->month)
            ->where('tahun_surat', (int) now()->year)
            ->count();

        $riwayatTerbaru = $riwayatQuery
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $totalPegawaiAktif = Pegawai::query()->where('status_aktif', true)->count();
        $totalTemplateAktif = TemplateSurat::query()->where('status_aktif', true)->count();
        $pendingCount = $user->isAdmin() ? $this->persetujuanService->pendingCount() : 0;

        return view('dashboard.index', [
            'user' => $user,
            'instansi' => $instansi,
            'templateAktif' => $templateAktif,
            'riwayatTerbaru' => $riwayatTerbaru,
            'totalSurat' => $totalSurat,
            'suratBulanIni' => $suratBulanIni,
            'totalPegawaiAktif' => $totalPegawaiAktif,
            'totalTemplateAktif' => $totalTemplateAktif,
            'pendingCount' => $pendingCount,
            'perluDilanjutkan' => RiwayatSurat::query()
                ->with('template')
                ->where('user_id', $user->id)
                ->whereIn('status_surat', [RiwayatSurat::STATUS_DRAF, RiwayatSurat::STATUS_DITOLAK])
                ->orderByDesc('updated_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
