<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSurat;
use App\Services\ArsipSuratService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(Request $request): View
    {
        return view('notifikasi.index', [
            'daftar' => $request->user()->notifications()->paginate(15),
            'belumDibaca' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function jumlah(Request $request): JsonResponse
    {
        return response()->json(['jumlah' => $request->user()->unreadNotifications()->count()]);
    }

    public function buka(Request $request, ArsipSuratService $arsipService, string $notifikasi): RedirectResponse
    {
        $kabar = $request->user()->notifications()->findOrFail($notifikasi);
        $kabar->markAsRead();

        $surat = RiwayatSurat::query()->find($kabar->data['riwayat_id'] ?? 0);
        if (! $surat || ! $arsipService->canAccess($request->user(), $surat)) {
            return redirect()
                ->route('notifikasi.index')
                ->with('error', 'Surat pada pemberitahuan ini sudah dihapus.');
        }

        return redirect()->route('arsip.show', $surat);
    }

    public function bacaSemua(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return redirect()
            ->route('notifikasi.index')
            ->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
