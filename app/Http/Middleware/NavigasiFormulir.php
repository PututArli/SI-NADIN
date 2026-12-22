<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Formulir dikirim lewat fetch oleh resources/js/navigasi.js. Alamat tujuan dikirim sebagai JSON
 * agar peramban dapat menggantikan halaman formulir di riwayatnya. Tanpa JavaScript, pengalihan
 * tetap berjalan seperti biasa.
 */
class NavigasiFormulir
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->header('X-Navigasi') !== '1' || ! $response instanceof RedirectResponse) {
            return $response;
        }

        $json = response()->json(['tujuan' => $response->getTargetUrl()])->header('X-Navigasi', '1');
        foreach ($response->headers->getCookies() as $cookie) {
            $json->headers->setCookie($cookie);
        }

        return $json;
    }
}
