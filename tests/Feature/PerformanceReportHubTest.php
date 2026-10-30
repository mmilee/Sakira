<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceReportHubTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_address_is_saved_and_can_be_reset(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('pelaporan.laporan.hub.store'), ['module' => 'bappenas', 'url' => 'https://drive.google.com/drive/folders/example'])->assertRedirect(route('pelaporan.laporan.index'));
        $this->assertDatabaseHas('performance_report_hub_links', ['module' => 'bappenas', 'url' => 'https://drive.google.com/drive/folders/example']);
        $this->post(route('pelaporan.laporan.hub.store'), ['module' => 'bappenas', 'url' => ''])->assertRedirect(route('pelaporan.laporan.index'));
        $this->assertDatabaseMissing('performance_report_hub_links', ['module' => 'bappenas']);
    }

    public function test_non_https_destination_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.hub.store'), ['module' => 'pemantik', 'url' => 'http://example.com'])->assertSessionHasErrors('url');
        $this->assertDatabaseMissing('performance_report_hub_links', ['module' => 'pemantik']);
    }

    public function test_unknown_module_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.hub.store'), ['module' => 'other', 'url' => 'https://example.com'])->assertSessionHasErrors('module');
    }

    public function test_guest_cannot_change_destination(): void
    {
        $this->post(route('pelaporan.laporan.hub.store'), ['module' => 'pemantik', 'url' => 'https://example.com'])->assertRedirect(route('login'));
    }
}
