<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class TargetPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        if (! Schema::hasTable('planning_sheet_links')) {
            Schema::create('planning_sheet_links', function (Blueprint $table): void {
                $table->unsignedInteger('year')->primary();
                $table->text('satker_url')->nullable();
                $table->text('individu_url')->nullable();
                $table->timestamps();
            });
        }
    }

    private function payload(): array
    {
        return ['year' => 2029, 'sasaran' => 'Sasaran baru', 'kode' => 'IKK.TEST', 'nama_indikator' => 'Indikator baru', 'target' => '0', 'satuan' => 'Penemuan'];
    }

    public function test_zero_target_creates_year_indicator_and_sasaran(): void
    {
        $this->actingAs(User::factory()->create())->post(route('target.plan.store'), $this->payload())
            ->assertRedirect(route('target.plan.year', ['year' => 2029]));
        $this->assertDatabaseHas('target_kinerjas', ['tahun' => 2029, 'target' => '0']);
        $this->assertDatabaseHas('target_plan_details', ['sasaran' => 'Sasaran baru']);
        $this->assertDatabaseHas('planning_sheet_links', ['year' => 2029]);
        $this->get(route('target.plan.year', ['year' => 2029]))->assertOk()->assertSee('Indikator baru');
    }

    public function test_comma_decimal_is_preserved_and_existing_links_are_not_replaced(): void
    {
        DB::table('planning_sheet_links')->insert(['year' => 2029, 'satker_url' => 'https://docs.google.com/spreadsheets/d/existing/edit', 'individu_url' => null, 'created_at' => now(), 'updated_at' => now()]);
        $payload = $this->payload();
        $payload['target'] = '92,75';
        $this->actingAs(User::factory()->create())->post(route('target.plan.store'), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('target_kinerjas', ['tahun' => 2029, 'target' => '92.75']);
        $this->assertDatabaseHas('planning_sheet_links', ['year' => 2029, 'satker_url' => 'https://docs.google.com/spreadsheets/d/existing/edit']);
    }

    public function test_duplicate_submission_does_not_create_another_target(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('target.plan.store'), $this->payload())->assertSessionHasNoErrors();
        $this->post(route('target.plan.store'), $this->payload())->assertSessionHasErrors('kode');
        $this->assertDatabaseCount('target_plan_details', 1);
    }

    public function test_invalid_request_creates_no_indicator(): void
    {
        $payload = $this->payload();
        $payload['year'] = 2101;
        $this->actingAs(User::factory()->create())->post(route('target.plan.store'), $payload)->assertSessionHasErrors('year');
        $this->assertDatabaseMissing('indikator_kinerjas', ['kode' => 'IKK.TEST']);
    }

    public function test_guest_cannot_create_target(): void
    {
        $this->post(route('target.plan.store'), $this->payload())->assertRedirect(route('login'));
        $this->assertDatabaseMissing('indikator_kinerjas', ['kode' => 'IKK.TEST']);
    }
}
