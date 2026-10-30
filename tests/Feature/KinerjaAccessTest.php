<?php

namespace Tests\Feature;

use App\Http\Middleware\RestrictKinerjaChanges;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class KinerjaAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', RestrictKinerjaChanges::class])->group(function (): void {
            Route::get('/access-test/read', fn () => response('Data kinerja'))->name('access-test.read');
            Route::get('/access-test/edit', fn () => response('Form edit'))->name('access-test.edit');
            Route::match(['POST', 'PUT', 'PATCH', 'DELETE'], '/access-test/write', fn () => response('Saved'))->name('access-test.write');
        });
    }

    private function userWithAccess(bool $admin): User
    {
        $user = new User;
        $user->id = 123;
        $user->name = 'Pengguna uji';
        $user->email = 'access-test@example.test';
        $user->is_admin = $admin;

        return $user;
    }

    public function test_viewer_can_read_but_cannot_open_edit_or_change_data(): void
    {
        $this->actingAs($this->userWithAccess(false));
        $this->get('/access-test/read')->assertOk();
        $this->get('/access-test/edit')->assertForbidden();

        foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
            $this->json($method, '/access-test/write', ['is_admin' => true])->assertForbidden();
        }
    }

    public function test_admin_can_read_edit_and_change_data(): void
    {
        $this->actingAs($this->userWithAccess(true));
        $this->get('/access-test/read')->assertOk();
        $this->get('/access-test/edit')->assertOk();

        foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
            $this->json($method, '/access-test/write')->assertOk();
        }
    }

    public function test_guest_cannot_change_data(): void
    {
        $this->postJson('/access-test/write')->assertForbidden();
    }

    public function test_role_is_not_mass_assignable(): void
    {
        $user = new User;
        $this->assertNotContains('is_admin', $user->getFillable());
    }

    public function test_viewer_controls_are_hidden_while_admin_controls_are_visible(): void
    {
        $template = '<button @cannot("manage-kinerja") hidden @endcannot>Tambah</button>';
        $this->actingAs($this->userWithAccess(false));
        $this->assertStringContainsString('hidden', \Illuminate\Support\Facades\Blade::render($template));
        $this->actingAs($this->userWithAccess(true));
        $this->assertStringNotContains('hidden', \Illuminate\Support\Facades\Blade::render($template));
    }
}
