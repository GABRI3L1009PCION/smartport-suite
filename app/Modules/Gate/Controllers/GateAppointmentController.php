<?php

namespace App\Modules\Gate\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GateAppointment;
use App\Services\AuditLogger;
use App\Services\EventPublisher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GateAppointmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $appointments = GateAppointment::query()
            ->where('tenant_id', $request->attributes->get('tenant_id'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->orderBy('appointment_at')
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json($appointments);
    }

    public function store(Request $request, EventPublisher $events, AuditLogger $auditLogger): JsonResponse
    {
        $validated = $request->validate([
            'truck_plate' => ['required', 'string', 'max:20'],
            'driver_name' => ['required', 'string', 'max:120'],
            'container_number' => ['nullable', 'string', 'max:20'],
            'appointment_at' => ['required', 'date'],
            'documents' => ['nullable', 'array'],
        ]);

        $appointment = GateAppointment::create([
            ...$validated,
            'tenant_id' => $request->attributes->get('tenant_id'),
            'organization_id' => $request->attributes->get('organization_id'),
            'reference' => 'GATE-'.Str::upper(Str::random(8)),
            'status' => 'scheduled',
        ]);

        $events->publish([
            'tenant_id' => $appointment->tenant_id,
            'organization_id' => $appointment->organization_id,
            'event_name' => 'GateAppointmentCreated',
            'idempotency_key' => (string) Str::uuid(),
            'aggregate_type' => 'GateAppointment',
            'aggregate_id' => (string) $appointment->id,
            'payload' => $appointment->toArray(),
        ]);

        $auditLogger->log([
            'tenant_id' => $appointment->tenant_id,
            'organization_id' => $appointment->organization_id,
            'user_id' => $request->user()?->id,
            'action' => 'gate.appointment.created',
            'entity_type' => 'gate_appointment',
            'entity_id' => $appointment->id,
            'after_state' => $appointment->toArray(),
        ]);

        return response()->json($appointment, 201);
    }

    public function checkIn(Request $request, GateAppointment $appointment, EventPublisher $events): JsonResponse
    {
        $this->assertTenant($request, $appointment);

        $appointment->update(['status' => 'checked_in', 'check_in_at' => now()]);

        $events->publish([
            'tenant_id' => $appointment->tenant_id,
            'organization_id' => $appointment->organization_id,
            'event_name' => 'TruckCheckedIn',
            'aggregate_type' => 'GateAppointment',
            'aggregate_id' => (string) $appointment->id,
            'idempotency_key' => (string) Str::uuid(),
            'payload' => ['reference' => $appointment->reference, 'status' => $appointment->status],
        ]);

        return response()->json($appointment->fresh());
    }

    public function checkOut(Request $request, GateAppointment $appointment, EventPublisher $events): JsonResponse
    {
        $this->assertTenant($request, $appointment);

        $appointment->update(['status' => 'checked_out', 'check_out_at' => now()]);

        $events->publish([
            'tenant_id' => $appointment->tenant_id,
            'organization_id' => $appointment->organization_id,
            'event_name' => 'TruckCheckedOut',
            'aggregate_type' => 'GateAppointment',
            'aggregate_id' => (string) $appointment->id,
            'idempotency_key' => (string) Str::uuid(),
            'payload' => ['reference' => $appointment->reference, 'status' => $appointment->status],
        ]);

        return response()->json($appointment->fresh());
    }

    private function assertTenant(Request $request, GateAppointment $appointment): void
    {
        abort_unless((int) $appointment->tenant_id === (int) $request->attributes->get('tenant_id'), 404);
    }
}
