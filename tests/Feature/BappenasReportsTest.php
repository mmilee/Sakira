<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BappenasReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_save_reports(): void
    {
        $this->post(route('pelaporan.bappenas.reports.store'))->assertRedirect(route('login'));
    }

    public function test_saved_url_is_used_by_clickable_preview(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('pelaporan.bappenas.reports.store'), [
            'report_id' => 1, 'title' => 'Capaian terbaru', 'url' => 'https://heyzine.com/flip-book/example.html',
        ])->assertRedirect(route('pelaporan.bappenas.2025'));
        $this->assertDatabaseHas('bappenas_reports', ['id' => 1, 'url' => 'https://heyzine.com/flip-book/example.html']);
        $this->get(route('pelaporan.bappenas.2025'))->assertSee('href="https://heyzine.com/flip-book/example.html"', false)->assertDontSee('Buka Flipbook');
    }

    public function test_new_reports_require_image_and_reject_unsafe_urls(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('pelaporan.bappenas.reports.store'), ['title' => 'Laporan', 'url' => 'https://example.com/report'])->assertSessionHasErrors('image');
        $this->post(route('pelaporan.bappenas.reports.store'), ['report_id' => 1, 'title' => 'Laporan', 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');
    }

    public function test_new_report_stores_image_and_preserves_default_report(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create())->post(route('pelaporan.bappenas.reports.store'), [
            'title' => 'Laporan tambahan', 'url' => 'https://example.com/report',
            'image' => UploadedFile::fake()->image('preview.png'),
        ])->assertRedirect(route('pelaporan.bappenas.2025'));
        $report = DB::table('bappenas_reports')->where('title', 'Laporan tambahan')->first();
        $this->assertNotNull($report);
        Storage::disk('public')->assertExists(substr($report->image_path, strlen('storage/')));
        $this->assertDatabaseHas('bappenas_reports', ['id' => 1]);
    }
}
