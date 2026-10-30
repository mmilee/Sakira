<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DashboardPresenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_presence_requires_authentication(): void
    {
        $this->getJson(route('dashboard.presence'))->assertUnauthorized();
    }

    public function test_recent_authenticated_sessions_are_unique_and_stale_sessions_are_excluded(): void
    {
        config(['session.driver' => 'database']);
        $viewer = User::factory()->create();
        $recent = User::factory()->create();
        $stale = User::factory()->create();
        foreach ([['recent-a', $recent->id, now()->timestamp], ['recent-b', $recent->id, now()->timestamp], ['old', $stale->id, now()->subMinutes(6)->timestamp], ['guest', null, now()->timestamp]] as [$id, $userId, $activity]) {
            DB::table('sessions')->insert(['id' => $id, 'user_id' => $userId, 'payload' => '', 'last_activity' => $activity]);
        }
        $response = $this->actingAs($viewer)->getJson(route('dashboard.presence'))->assertOk()->assertJsonCount(2, 'users');
        $ids = array_column($response->json('users'), 'id');
        $this->assertContains($viewer->id, $ids);
        $this->assertContains($recent->id, $ids);
        $this->assertNotContains($stale->id, $ids);
        $this->assertArrayNotHasKey('email', $response->json('users.0'));
    }

    public function test_non_database_sessions_show_only_current_account(): void
    {
        config(['session.driver' => 'array']);
        $viewer = User::factory()->create();
        $this->actingAs($viewer)->getJson(route('dashboard.presence'))->assertOk()
            ->assertJsonCount(1, 'users')->assertJsonPath('users.0.id', $viewer->id)
            ->assertJsonPath('database_sessions', false);
    }
}
