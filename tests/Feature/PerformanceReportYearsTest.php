<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceReportYearsTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_add_a_future_year(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.years.store'), [
            'year_action' => 'create', 'year' => 2030,
            'url' => 'https://drive.google.com/drive/folders/example', 'deadline' => '31 Januari 2031',
        ])->assertRedirect(route('pelaporan.laporan.index'));
        $this->assertDatabaseHas('performance_report_years', ['year' => 2030, 'deadline' => '31 Januari 2031']);
    }

    public function test_duplicate_year_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.years.store'), [
            'year_action' => 'create', 'year' => 2025,
        ])->assertSessionHasErrors('year');
        $this->assertDatabaseCount('performance_report_years', 5);
    }

    public function test_existing_year_can_be_updated(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.years.store'), [
            'year_action' => 'update', 'year' => 2026,
            'url' => 'https://drive.google.com/file/d/example/view', 'deadline' => '30 Juli 2026',
        ])->assertRedirect(route('pelaporan.laporan.index'));
        $this->assertDatabaseHas('performance_report_years', ['year' => 2026, 'url' => 'https://drive.google.com/file/d/example/view']);
    }

    public function test_untrusted_drive_lookalike_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.years.store'), [
            'year_action' => 'update', 'year' => 2026,
            'url' => 'https://drive.google.com.example.org/file/d/example/view',
        ])->assertSessionHasErrors('url');
        $this->assertDatabaseHas('performance_report_years', ['year' => 2026, 'url' => null]);
    }

    public function test_guest_cannot_change_year_settings(): void
    {
        $this->post(route('pelaporan.laporan.years.store'), ['year_action' => 'create', 'year' => 2030])->assertRedirect(route('login'));
        $this->assertDatabaseMissing('performance_report_years', ['year' => 2030]);
    }
}
