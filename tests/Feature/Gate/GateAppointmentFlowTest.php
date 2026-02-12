<?php

namespace Tests\Feature\Gate;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GateAppointmentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_checkin_checkout_appointment(): void
    {
        $this->seed();
        $user = User::where('email', 'admin@smartport.local')->firstOrFail();
        $token = $this->issueToken($user);

        $create = $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->postJson('/api/v1/gate/appointments', [
                'truck_plate' => 'C123BCD',
                'driver_name' => 'Juan Pérez',
                'container_number' => 'MSCU1234567',
                'appointment_at' => now()->addHour()->toIso8601String(),
            ])
            ->assertCreated();

        $id = $create->json('id');

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->postJson("/api/v1/gate/appointments/{$id}/check-in")
            ->assertOk()
            ->assertJsonPath('status', 'checked_in');

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->postJson("/api/v1/gate/appointments/{$id}/check-out")
            ->assertOk()
            ->assertJsonPath('status', 'checked_out');
    }

    private function issueToken(User $user): string
    {
        $plain = 'test-token-'.uniqid();
        $user->update(['api_token' => hash('sha256', $plain)]);

        return $plain;
    }
}
