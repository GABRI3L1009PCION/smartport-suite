<?php

namespace App\Modules\Core\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DomainEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $events = DomainEvent::query()
            ->where('tenant_id', $request->attributes->get('tenant_id'))
            ->when($request->filled('event_name'), fn ($query) => $query->where('event_name', $request->string('event_name')))
            ->orderByDesc('occurred_at')
            ->paginate((int) $request->integer('per_page', 20));

        return response()->json($events);
    }
}
