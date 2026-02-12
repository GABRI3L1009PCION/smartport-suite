<?php

namespace Tests\Feature\Dashboard;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RealtimeDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_endpoint_returns_kpis(): void
    {
        $this->seed();
        $user = User::where('email', 'admin@smartport.local')->firstOrFail();
        $token = $this->issueToken($user);

        $this->withHeaders(['Authorization' => 'Bearer '.$token])
            ->getJson('/api/v1/dashboard/realtime')
            ->assertOk()
            ->assertJsonStructure(['generated_at', 'gate', 'track_trace']);
    }

    private function issueToken(User $user): string
    {
        $plain = 'test-token-'.uniqid();
        $user->update(['api_token' => hash('sha256', $plain)]);

        return $plain;
    }
}
