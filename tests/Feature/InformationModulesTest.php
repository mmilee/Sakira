<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InformationModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_modules_require_login(): void
    {
        $this->get(route('informasi.index'))->assertRedirect(route('login'));
        $this->post(route('informasi.modules.store'))->assertRedirect(route('login'));
    }

    public function test_new_module_is_saved_and_its_cover_links_to_pdf(): void
    {
        $this->actingAs(User::factory()->create());
        $url = 'https://drive.google.com/file/d/example123/view';
        $this->post(route('informasi.modules.store'), ['title' => 'Panduan Baru', 'url' => $url])
            ->assertRedirect(route('informasi.index'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('information_modules', ['title' => 'Panduan Baru', 'url' => $url]);
        $this->get(route('informasi.index'))->assertOk()->assertSee('Panduan Baru')->assertSee('href="'.$url.'"', false)
            ->assertSee('1PbhkfMPRp9XHF52UovClW3sKRRq1q787');
    }

    public function test_invalid_address_does_not_create_module(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['https://example.com/file/d/example/view', 'https://user@drive.google.com/file/d/example/view', 'javascript:alert(1)'] as $url) {
            $this->post(route('informasi.modules.store'), ['title' => 'Panduan', 'url' => $url])->assertSessionHasErrors('url');
        }
        $this->assertDatabaseCount('information_modules', 0);
    }
}
