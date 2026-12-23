<?php

namespace App\Http\Controllers;

use App\Models\User;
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

    public function showLogin(): View
    {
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

            return $this->gagal($request, 'Terlalu banyak percobaan masuk. Coba lagi dalam ' . $seconds . ' detik.');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            $this->auditService->record('login_failed', $request, ['email' => $credentials['email']]);

            return $this->gagal($request, 'Email atau kata sandi tidak sesuai.');
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->bisaMasuk()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $this->auditService->record('login_blocked_inactive', $request, ['email' => $credentials['email']]);

            return $this->gagal($request, 'Akun Anda dinonaktifkan. Hubungi Admin Tata Usaha.');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $user->update(['terakhir_masuk' => now()]);
        $this->auditService->record('login_success', $request, ['email' => $user->email, 'role' => $user->role]);

        if ($credentials['password'] === User::KATA_SANDI_CONTOH) {
            $request->session()->flash('peringatan', 'Akun ini masih memakai kata sandi contoh yang diketahui umum. Ganti lewat menu Akun Saya.');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->auditService->record('logout', $request, ['email' => $request->user()?->email]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda sudah keluar.');
    }

    private function gagal(Request $request, string $pesan): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => $pesan]);
    }
}
