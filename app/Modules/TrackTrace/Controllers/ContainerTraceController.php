<?php

namespace App\Modules\TrackTrace\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContainerEvent;
use App\Models\ContainerSnapshot;
use App\Services\AuditLogger;
use App\Services\EventPublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContainerTraceController extends Controller
{
    public function recordEvent(Request $request, EventPublisher $events, AuditLogger $audit): JsonResponse
    {
        $validated = $request->validate([
            'container_number' => ['required', 'string', 'max:20'],
            'event_type' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:80'],
            'status' => ['required', 'string', 'max:50'],
            'event_at' => ['required', 'date'],
            'payload' => ['nullable', 'array'],
        ]);

        $tenantId = (int) $request->attributes->get('tenant_id');
        $organizationId = $request->attributes->get('organization_id');

        $event = ContainerEvent::create([
            ...$validated,
            'tenant_id' => $tenantId,
            'organization_id' => $organizationId,
            'source' => 'api',
        ]);

        ContainerSnapshot::updateOrCreate(
            ['tenant_id' => $tenantId, 'container_number' => $validated['container_number']],
            [
                'organization_id' => $organizationId,
                'current_location' => $validated['location'],
                'current_status' => $validated['status'],
                'last_event_at' => $validated['event_at'],
                'attributes' => $validated['payload'] ?? [],
            ]
        );

        $events->publish([
            'tenant_id' => $tenantId,
            'organization_id' => $organizationId,
            'event_name' => $validated['event_type'],
            'aggregate_type' => 'Container',
            'aggregate_id' => $validated['container_number'],
            'idempotency_key' => (string) Str::uuid(),
            'payload' => $event->toArray(),
        ]);

        $audit->log([
            'tenant_id' => $tenantId,
            'organization_id' => $organizationId,
            'user_id' => $request->user()?->id,
            'action' => 'container.event.recorded',
            'entity_type' => 'container',
            'entity_id' => $validated['container_number'],
            'after_state' => $event->toArray(),
        ]);

        return response()->json($event, 201);
    }

    public function timeline(Request $request, string $containerNumber): JsonResponse
    {
        $tenantId = (int) $request->attributes->get('tenant_id');

        $events = ContainerEvent::query()
            ->where('tenant_id', $tenantId)
            ->where('container_number', $containerNumber)
            ->orderBy('event_at')
            ->get();

        $snapshot = ContainerSnapshot::query()
            ->where('tenant_id', $tenantId)
            ->where('container_number', $containerNumber)
            ->first();

        return response()->json([
            'container_number' => $containerNumber,
            'snapshot' => $snapshot,
            'events' => $events,
        ]);
    }
}
