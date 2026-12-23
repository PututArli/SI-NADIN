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

        if ($user && ! $user->bisaMasuk()) {
            $this->auditService->record('session_revoked_inactive', $request, ['email' => $user->email]);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi Admin Tata Usaha.']);
        }

        return $next($request);
    }
}
