<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_public_role_cannot_open_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'public']);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_open_dashboard_and_create_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Warga Baru',
                'email' => 'warga@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'public',
            ])
            ->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'warga@example.com',
            'role' => 'public',
        ]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->delete("/admin/users/{$admin->id}")
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_database_seeder_does_not_create_a_default_admin_account(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseMissing('users', [
            'email' => 'admin@desasingajaya.id',
        ]);
    }

    public function test_admin_can_be_provisioned_with_a_unique_interactive_password(): void
    {
        $password = 'unique-admin-password-2026';

        $this->artisan('admin:create')
            ->expectsQuestion('Administrator name', 'New Administrator')
            ->expectsQuestion('Administrator email', 'new-admin@example.com')
            ->expectsQuestion('Password (minimum 12 characters)', $password)
            ->expectsQuestion('Confirm password', $password)
            ->assertSuccessful();

        $admin = User::where('email', 'new-admin@example.com')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check($password, $admin->password));
    }
}
