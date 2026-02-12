<?php

namespace Tests\Feature\TrackTrace;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackTraceTimelineTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_record_container_event_and_fetch_timeline(): void
    {
        $this->seed();
        $user = User::where('email', 'admin@smartport.local')->firstOrFail();
        $token = $this->issueToken($user);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->postJson('/api/v1/track-trace/events', [
                'container_number' => 'MSCU7654321',
                'event_type' => 'ContainerGateIn',
                'location' => 'Gate-01',
                'status' => 'in_terminal',
                'event_at' => now()->toIso8601String(),
                'payload' => ['weight_kg' => 22000],
            ])
            ->assertCreated();

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/v1/track-trace/containers/MSCU7654321/timeline')
            ->assertOk()
            ->assertJsonPath('container_number', 'MSCU7654321')
            ->assertJsonCount(1, 'events');
    }

    private function issueToken(User $user): string
    {
        $plain = 'test-token-'.uniqid();
        $user->update(['api_token' => hash('sha256', $plain)]);

        return $plain;
    }
}
