<?php

use App\Modules\Core\Controllers\AuthController;
use App\Modules\Core\Controllers\EventController;
use App\Modules\Dashboard\Controllers\RealtimeDashboardController;
use App\Modules\Gate\Controllers\GateAppointmentController;
use App\Modules\TrackTrace\Controllers\ContainerTraceController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware(['api.token'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/core/events', [EventController::class, 'index'])
            ->middleware('permission:core.events.read');

        Route::get('/dashboard/realtime', [RealtimeDashboardController::class, 'index'])
            ->middleware('permission:dashboard.read');

        Route::get('/gate/appointments', [GateAppointmentController::class, 'index'])
            ->middleware('permission:gate.appointments.read');
        Route::post('/gate/appointments', [GateAppointmentController::class, 'store'])
            ->middleware('permission:gate.appointments.write');
        Route::post('/gate/appointments/{appointment}/check-in', [GateAppointmentController::class, 'checkIn'])
            ->middleware('permission:gate.appointments.checkin');
        Route::post('/gate/appointments/{appointment}/check-out', [GateAppointmentController::class, 'checkOut'])
            ->middleware('permission:gate.appointments.checkout');

        Route::post('/track-trace/events', [ContainerTraceController::class, 'recordEvent'])
            ->middleware('permission:tracktrace.events.write');
        Route::get('/track-trace/containers/{containerNumber}/timeline', [ContainerTraceController::class, 'timeline'])
            ->middleware('permission:tracktrace.events.read');
    });
});
