<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemantikDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_future_year_can_be_added(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.pemantik.documents.store'), [
            'action' => 'create', 'year' => 2030, 'url' => 'https://drive.google.com/drive/folders/example',
        ])->assertRedirect(route('pelaporan.pemantik'));
        $this->assertDatabaseHas('pemantik_documents', ['year' => 2030, 'url' => 'https://drive.google.com/drive/folders/example']);
        $this->get(route('pelaporan.pemantik'))->assertOk()->assertSee('2030');
    }

    public function test_duplicate_does_not_overwrite_existing_address(): void
    {
        $this->actingAs(User::factory()->create());
        $url = 'https://docs.google.com/spreadsheets/d/example/edit';
        $this->post(route('pelaporan.pemantik.documents.store'), ['action' => 'update', 'year' => 2025, 'url' => $url])->assertRedirect();
        $this->post(route('pelaporan.pemantik.documents.store'), ['action' => 'create', 'year' => 2025, 'url' => 'https://drive.google.com/file/d/other/view'])->assertSessionHasErrors('year');
        $this->assertDatabaseHas('pemantik_documents', ['year' => 2025, 'url' => $url]);
    }

    public function test_address_can_be_cleared_without_removing_year(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.pemantik.documents.store'), ['action' => 'update', 'year' => 2026, 'url' => ''])->assertRedirect();
        $this->assertDatabaseHas('pemantik_documents', ['year' => 2026, 'url' => null]);
    }

    public function test_lookalike_host_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.pemantik.documents.store'), ['action' => 'update', 'year' => 2025, 'url' => 'https://drive.google.com.example.org/file'])->assertSessionHasErrors('url');
    }

    public function test_missing_year_cannot_be_updated(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.pemantik.documents.store'), ['action' => 'update', 'year' => 2099])->assertNotFound();
    }

    public function test_guest_cannot_change_documents(): void
    {
        $this->post(route('pelaporan.pemantik.documents.store'), ['action' => 'create', 'year' => 2030])->assertRedirect(route('login'));
        $this->assertDatabaseMissing('pemantik_documents', ['year' => 2030]);
    }
}
