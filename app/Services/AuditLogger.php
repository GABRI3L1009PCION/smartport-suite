<?php

namespace App\Services;

use App\Models\AuditLog;

class AuditLogger
{
    public function log(array $data): AuditLog
    {
        $signatureSource = json_encode([
            $data['tenant_id'] ?? null,
            $data['organization_id'] ?? null,
            $data['user_id'] ?? null,
            $data['action'] ?? null,
            $data['entity_type'] ?? null,
            $data['entity_id'] ?? null,
            $data['after_state'] ?? null,
            now()->toIso8601String(),
        ]);

        return AuditLog::create([
            'tenant_id' => $data['tenant_id'] ?? null,
            'organization_id' => $data['organization_id'] ?? null,
            'user_id' => $data['user_id'] ?? null,
            'action' => $data['action'],
            'entity_type' => $data['entity_type'] ?? null,
            'entity_id' => (string) ($data['entity_id'] ?? ''),
            'before_state' => $data['before_state'] ?? null,
            'after_state' => $data['after_state'] ?? null,
            'context' => $data['context'] ?? null,
            'signature' => hash_hmac('sha256', $signatureSource, config('app.key')),
            'created_at' => now(),
        ]);
    }
}
