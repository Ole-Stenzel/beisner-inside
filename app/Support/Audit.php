<?php

namespace App\Support;

use App\Models\AuditLog;

/**
 * Schreibt einen Eintrag ins Protokoll.
 * Beispiel: Audit::log('rechte.geaendert', 'Rolle Vertrieb', ['neu' => [...]]);
 */
class Audit
{
    public static function log(string $action, ?string $subject = null, array $details = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject' => $subject,
            'details' => $details ?: null,
            'ip_address' => request()?->ip(),
        ]);
    }
}
