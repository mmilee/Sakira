<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerformanceReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_manage_documents(): void
    {
        $this->post(route('pelaporan.laporan.store'))->assertRedirect(route('login'));
    }

    public function test_link_update_makes_cover_clickable(): void
    {
        $report = DB::table('performance_reports')->first();
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.store'), [
            'report_id' => $report->id, 'year' => 2026, 'period' => 'Semester I',
            'title' => 'Laporan Kinerja Semester I', 'url' => 'https://drive.google.com/file/d/example/view',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('performance_reports', ['id' => $report->id, 'url' => 'https://drive.google.com/file/d/example/view']);
        $this->get(route('pelaporan.dokumen'))->assertSee('href="https://drive.google.com/file/d/example/view"', false);
    }

    public function test_document_can_be_saved_without_url(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.store'), [
            'year' => 2027, 'period' => 'Tahunan', 'title' => 'Laporan 2027',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('performance_reports', ['year' => 2027, 'url' => null]);
    }

    public function test_unsafe_url_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.store'), [
            'year' => 2026, 'period' => 'Tahunan', 'title' => 'Laporan', 'url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('url');
    }

    public function test_uploaded_cover_is_stored(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create())->post(route('pelaporan.laporan.store'), [
            'year' => 2028, 'period' => 'Tahunan', 'title' => 'Laporan 2028',
            'cover' => UploadedFile::fake()->image('cover.png'),
        ])->assertSessionHasNoErrors();
        $report = DB::table('performance_reports')->where('year', 2028)->first();
        Storage::disk('public')->assertExists(substr($report->cover_path, strlen('storage/')));
    }
}
