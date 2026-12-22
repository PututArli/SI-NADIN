<?php

namespace App\Http\Middleware;

use App\Services\Security\SecurityAuditService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountActive
{
    public function __construct(
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->pegawai_id) {
            $user->loadMissing('pegawai');
            if ($user->pegawai && ! $user->pegawai->status_aktif) {
                $this->auditService->record('session_revoked_inactive', $request, [
                    'user_id' => $user->id,
                    'email' => $user->email,
                ]);

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors(['email' => 'Akun pegawai Anda berstatus nonaktif. Hubungi Administrator Tata Usaha.']);
            }
        }

        return $next($request);
    }
}
