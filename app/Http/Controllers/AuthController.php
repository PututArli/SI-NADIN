<?php

namespace App\Http\Controllers;

use App\Services\Security\SecurityAuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->auditService->record('login_throttled', $request, [
                'email' => $credentials['email'],
                'retry_after' => $seconds,
            ]);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam ' . $seconds . ' detik.']);
        }

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($throttleKey, 60);
            $this->auditService->record('login_failed', $request, [
                'email' => $credentials['email'],
            ]);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        $user = Auth::user();
        if ($user && $user->pegawai_id) {
            $user->loadMissing('pegawai');
            if ($user->pegawai && ! $user->pegawai->status_aktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                $this->auditService->record('login_blocked_inactive', $request, [
                    'email' => $credentials['email'],
                ]);

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Akun pegawai Anda berstatus nonaktif. Hubungi Administrator Tata Usaha.']);
            }
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $this->auditService->record('login_success', $request, [
            'email' => $credentials['email'],
            'role' => $user?->role,
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $email = $request->user()?->email;
        $this->auditService->record('logout', $request, ['email' => $email]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari sistem.');
    }
}
