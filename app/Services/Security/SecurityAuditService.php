<?php

namespace App\Services\Security;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SecurityAuditService
{
    /**
     * Berkas log menyimpan rincian teknis selama 30 hari. Tabel log_aktivitas dibaca Admin dari aplikasi.
     * Kunci 'objek' berisi nama atau nomor yang dikenali Admin, misalnya nomor surat.
     */
    public function record(string $event, Request $request, array $context = []): void
    {
        $user = $request->user();

        Log::channel('security')->info($event, array_merge([
            'event' => $event,
            'ip' => $request->ip(),
            'user_id' => $user?->id,
            'method' => $request->method(),
            'path' => $request->path(),
            'user_agent' => substr((string) $request->userAgent(), 0, 180),
        ], $context));

        LogAktivitas::query()->create([
            'user_id' => $user?->id,
            'nama_pelaku' => Str::limit($user?->name ?? (string) ($context['email'] ?? ''), 147) ?: null,
            'peristiwa' => $event,
            'kelompok' => LogAktivitas::PERISTIWA[$event][0] ?? 'surat',
            'keterangan' => isset($context['objek']) ? Str::limit((string) $context['objek'], 250) : null,
            'rincian' => $context ?: null,
            'ip' => $request->ip(),
        ]);
    }
}
