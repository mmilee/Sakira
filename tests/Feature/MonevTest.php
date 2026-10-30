<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MonevTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_or_update_monev(): void
    {
        $this->get(route('monev.ikk-tim-kerja'))->assertRedirect(route('login'));
        $this->post(route('monev.documents.store', ['category' => 'ikk-tim-kerja']), ['year' => 2026])
            ->assertRedirect(route('login'));
        $this->assertDatabaseCount('monev_documents', 0);
    }

    public function test_document_is_clickable_and_updates_without_duplicate_rows(): void
    {
        $this->actingAs(User::factory()->create());
        $endpoint = route('monev.documents.store', ['category' => 'ikk-tim-kerja']);
        $url = 'https://docs.google.com/spreadsheets/d/example/edit?gid=123#gid=123';
        $this->post($endpoint, ['year' => 2026, 'url' => $url])->assertSessionHasNoErrors();
        $this->get(route('monev.ikk-tim-kerja'))->assertOk()->assertSee('href="'.$url.'"', false);
        $this->get(route('monev.kompetensi-asn'))->assertOk()->assertDontSee($url);
        $this->post($endpoint, ['year' => 2026, 'url' => ''])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('monev_documents', 1);
        $this->assertDatabaseHas('monev_documents', ['category' => 'ikk-tim-kerja', 'year' => 2026, 'url' => null]);
        $this->get(route('monev.ikk-tim-kerja'))->assertDontSee('href="'.$url.'"', false);
    }

    public function test_selected_year_is_displayed_without_applying_2026_schedule_to_other_years(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('monev.output-tim-kerja', ['year' => 2026]))
            ->assertOk()->assertSee('Tanggal 1–3 setiap bulan');
        $this->get(route('monev.output-tim-kerja', ['year' => 2027]))
            ->assertOk()->assertViewHas('selectedYear', 2027)->assertDontSee('Tanggal 1–3 setiap bulan');
        $this->get(route('monev.output-tim-kerja', ['year' => 2030]))->assertRedirect()->assertSessionHasErrors('year');
    }

    public function test_asn_competency_only_uses_2025(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('monev.kompetensi-asn'))->assertOk()
            ->assertViewHas('selectedYear', 2025)->assertViewHas('years', [2025])
            ->assertDontSee('class="monev-archives"', false);
        $this->post(route('monev.documents.store', ['category' => 'kompetensi-asn']), [
            'year' => 2026, 'url' => 'https://docs.google.com/spreadsheets/d/example/edit',
        ])->assertSessionHasErrors('year');
        $this->assertDatabaseCount('monev_documents', 0);
    }

    public function test_invalid_document_addresses_and_years_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $endpoint = route('monev.documents.store', ['category' => 'ikk-tim-kerja']);
        foreach (['https://example.com/spreadsheets/d/example', 'https://docs.google.com.evil.test/spreadsheets/d/example', 'https://user@docs.google.com/spreadsheets/d/example'] as $url) {
            $this->post($endpoint, ['year' => 2026, 'url' => $url])->assertSessionHasErrors('url');
        }
        $this->post($endpoint, ['year' => 2030])->assertSessionHasErrors('year');
        $this->post(route('monev.documents.store', ['category' => 'unknown']), ['year' => 2026])->assertNotFound();
        $this->assertDatabaseCount('monev_documents', 0);
    }
}
