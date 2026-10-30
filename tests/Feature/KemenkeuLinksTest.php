<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KemenkeuLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_save_link(): void
    {
        $this->post(route('pelaporan.kemenkeu.links.store'))->assertRedirect(route('login'));
    }

    public function test_saved_link_is_used_in_preview(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.kemenkeu.links.store'), ['year' => 2025, 'url' => 'https://example.com/report'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('kemenkeu_links', ['year' => 2025, 'url' => 'https://example.com/report']);
        $this->get(route('pelaporan.kemenkeu.2025'))->assertSee('href="https://example.com/report"', false);
    }

    public function test_invalid_year_and_unsafe_url_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('pelaporan.kemenkeu.links.store'), ['year' => 2030, 'url' => 'javascript:alert(1)'])->assertSessionHasErrors(['year', 'url']);
        $this->assertDatabaseCount('kemenkeu_links', 0);
    }
}
