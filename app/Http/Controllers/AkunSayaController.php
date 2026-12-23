<?php

namespace App\Http\Controllers;

use App\Services\AkunService;
use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AkunSayaController extends Controller
{
    public function __construct(
        private readonly AkunService $akunService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function edit(Request $request): View
    {
        return view('akun-saya.edit', [
            'akun' => $request->user()->loadMissing('pegawai'),
            'jumlahSesiLain' => $this->akunService->jumlahSesiLain($request->user(), $request->session()->getId()),
        ]);
    }

    public function updateSandi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sandi_lama' => ['required', 'string', 'current_password'],
            'sandi_baru' => ['required', 'string', 'max:72', 'different:sandi_lama', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'sandi_lama.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'sandi_baru.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ], [
            'sandi_lama' => 'kata sandi saat ini',
            'sandi_baru' => 'kata sandi baru',
        ]);

        $user = $request->user();
        $wajib = $user->wajib_ganti_sandi;
        $request->session()->regenerate();
        $this->akunService->gantiSandi($user, $validated['sandi_baru'], wajibGanti: false, sesiYangDipertahankan: $request->session()->getId());
        $this->auditService->record('password_changed', $request);

        return redirect()
            ->route($wajib ? 'dashboard' : 'akun-saya.edit')
            ->with('status', 'Kata sandi diganti. Perangkat lain sudah dikeluarkan dari akun ini.');
    }

    public function tutupSesiLain(Request $request): RedirectResponse
    {
        $this->akunService->tutupSesi($request->user(), $request->session()->getId());
        $this->auditService->record('other_sessions_closed', $request);

        return redirect()
            ->route('akun-saya.edit')
            ->with('status', 'Perangkat lain sudah dikeluarkan dari akun ini.');
    }
}
