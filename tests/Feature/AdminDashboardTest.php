<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_can_be_rendered(): void
    {
        // Seed first
        $this->seed();

        $admin = User::where('role', 'superadmin')->first();
        $this->assertNotNull($admin);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);

        // Verify that the popularRoomsChart and dailyReservationsChart canvas elements exist
        $response->assertSee('popularRoomsChart');
        $response->assertSee('dailyReservationsChart');

        // Check if Chart.js is loaded
        $response->assertSee('https://cdn.jsdelivr.net/npm/chart.js');

        // Print content to log or debug if needed
        $content = $response->getContent();
        // Check for any potential syntax errors or unescaped data attributes
        $this->assertStringContainsString('data-labels="[&quot;', $content);
    }
}
