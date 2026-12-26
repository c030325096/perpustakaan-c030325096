<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthAndUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }

    private function editor(): User
    {
        return User::query()->create([
            'name' => 'Editor',
            'email' => 'editor@example.test',
            'password' => Hash::make('password'),
            'role' => 'editor',
        ]);
    }

    public function test_login_page_can_be_viewed(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk Dashboard');
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $admin = $this->admin();

        $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->post(route('login'), ['email' => 'admin@example.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
    }

    public function test_login_is_throttled_after_too_many_attempts(): void
    {
        $key = 'admin@example.test|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => 'admin@example.test', 'password' => 'salah'])
                ->assertSessionHasErrors('email');
        }

        $this->post(route('login'), ['email' => 'admin@example.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        RateLimiter::clear($key);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $this->actingAs($this->admin())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_editor_cannot_access_user_management(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();

        $this->actingAs($editor)->post(route('admin.users.store'), [
            'name' => 'Baru',
            'email' => 'baru@example.test',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
    }

    public function test_admin_can_crud_users(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Staf Baru',
            'email' => 'staf@example.test',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'staf@example.test')->firstOrFail();
        $this->assertSame('editor', $user->role);

        $this->actingAs($admin)->get(route('admin.users.edit', $user))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.update', $user), [
            'name' => 'Staf Diubah',
            'email' => 'staf@example.test',
            'role' => 'admin',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame('admin', $user->fresh()->role);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['email' => 'staf@example.test']);
    }

    public function test_user_validation_rejects_invalid_input(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => 'bukan-email',
                'role' => 'superadmin',
                'password' => '123',
                'password_confirmation' => '456',
            ])->assertSessionHasErrors(['name', 'email', 'role', 'password']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
