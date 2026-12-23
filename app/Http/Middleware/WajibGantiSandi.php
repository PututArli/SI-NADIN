<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiSandi
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->wajib_ganti_sandi && ! $request->routeIs('akun-saya.*', 'logout')) {
            return redirect()
                ->route('akun-saya.edit')
                ->with('peringatan', 'Anda masuk dengan kata sandi sementara. Buat kata sandi baru untuk melanjutkan.');
        }

        return $next($request);
    }
}
