<?php

namespace App\Modules\Dashboard\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContainerSnapshot;
use App\Models\GateAppointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RealtimeDashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tenantId = (int) $request->attributes->get('tenant_id');

        $appointmentsByStatus = GateAppointment::query()
            ->selectRaw('status, count(*) as total')
            ->where('tenant_id', $tenantId)
            ->groupBy('status')
            ->pluck('total', 'status');

        $containersByStatus = ContainerSnapshot::query()
            ->selectRaw('current_status, count(*) as total')
            ->where('tenant_id', $tenantId)
            ->groupBy('current_status')
            ->pluck('total', 'current_status');

        return response()->json([
            'generated_at' => now()->toIso8601String(),
            'gate' => [
                'total_appointments' => GateAppointment::where('tenant_id', $tenantId)->count(),
                'status_breakdown' => $appointmentsByStatus,
            ],
            'track_trace' => [
                'active_containers' => ContainerSnapshot::where('tenant_id', $tenantId)->count(),
                'status_breakdown' => $containersByStatus,
            ],
        ]);
    }
}
