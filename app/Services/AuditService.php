<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Log an action to the audit_logs table.
     *
     * @param string $action
     * @param string $entityType
     * @param string|null $entityId
     * @param array|null $metadata
     * @return void
     */
    public static function log(string $action, string $entityType, ?string $entityId = null, ?array $metadata = null)
    {
        AuditLog::create([
            'user_id' => auth()->id(), // null if guest
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'ip_address' => Request::ip(),
            'metadata' => $metadata
        ]);
    }
}
