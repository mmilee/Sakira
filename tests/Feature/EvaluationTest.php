<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_save_evaluation_documents(): void
    {
        $this->post(route('evaluasi.store'), [])->assertRedirect(route('login'));
        $this->assertDatabaseCount('evaluation_documents', 0);
    }

    public function test_all_years_are_available_and_unsaved_cards_have_no_drive_action(): void
    {
        $this->actingAs(User::factory()->create())->get(route('evaluasi.index', ['year' => 2029]))
            ->assertOk()->assertSee('2025')->assertSee('2029')->assertSee('Belum tersedia')
            ->assertDontSee('Buka Google Drive');
    }

    public function test_documents_are_saved_updated_and_can_be_disabled_without_duplicates(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['evaluation_year' => 2029, 'semester' => 1, 'period_year' => 2029, 'url' => 'https://drive.google.com/drive/folders/example'];
        $this->post(route('evaluasi.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('evaluasi.index', ['year' => 2029]));
        $this->get(route('evaluasi.index', ['year' => 2029]))->assertSee($data['url']);
        $data['url'] = 'https://drive.google.com/file/d/another/view';
        $this->post(route('evaluasi.store'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseCount('evaluation_documents', 1);
        $this->assertDatabaseHas('evaluation_documents', ['evaluation_year' => 2029, 'url' => $data['url']]);
        $data['url'] = '';
        $this->post(route('evaluasi.store'), $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('evaluation_documents', ['evaluation_year' => 2029, 'url' => null]);
    }

    public function test_external_hosts_and_out_of_range_years_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $data = ['evaluation_year' => 2029, 'semester' => 1, 'period_year' => 2029, 'url' => 'https://drive.google.com.example.org/folder'];
        $this->post(route('evaluasi.store'), $data)->assertSessionHasErrors('url');
        $data['evaluation_year'] = 2030;
        $data['url'] = 'https://drive.google.com/drive/folders/example';
        $this->post(route('evaluasi.store'), $data)->assertSessionHasErrors('evaluation_year');
        $this->assertDatabaseCount('evaluation_documents', 0);
    }
}
