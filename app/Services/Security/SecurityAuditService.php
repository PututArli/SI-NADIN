<?php

namespace App\Services\Security;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SecurityAuditService
{
    public function record(string $event, Request $request, array $context = []): void
    {
        $payload = array_merge([
            'event' => $event,
            'ip' => $request->ip(),
            'user_id' => $request->user()?->id,
            'method' => $request->method(),
            'path' => $request->path(),
            'user_agent' => substr((string) $request->userAgent(), 0, 180),
        ], $context);

        Log::channel('security')->info($event, $payload);
    }
}
