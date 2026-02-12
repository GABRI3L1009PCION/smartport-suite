<?php

namespace App\Services;

use App\Models\DomainEvent;
use Illuminate\Support\Str;

class EventPublisher
{
    public function publish(array $event): DomainEvent
    {
        return DomainEvent::create([
            'event_id' => $event['event_id'] ?? Str::uuid()->toString(),
            'tenant_id' => $event['tenant_id'] ?? null,
            'organization_id' => $event['organization_id'] ?? null,
            'event_name' => $event['event_name'],
            'schema_version' => $event['schema_version'] ?? '1.0.0',
            'idempotency_key' => $event['idempotency_key'] ?? Str::uuid()->toString(),
            'aggregate_type' => $event['aggregate_type'] ?? null,
            'aggregate_id' => $event['aggregate_id'] ?? null,
            'payload' => $event['payload'] ?? [],
            'metadata' => $event['metadata'] ?? [],
            'occurred_at' => now(),
        ]);
    }
}
