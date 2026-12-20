<?php

namespace Tests\Feature;

use App\Filament\Pages\CreateAdminAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAccountManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_another_administrator_from_the_panel(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin-utama@example.com',
            'role' => 'admin',
        ]);
        User::factory()->create([
            'name' => 'Pengguna Publik',
            'role' => 'public',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Akun Administrator')
            ->assertSee('/admin/akun-administrator', false);

        $this->get('/admin/akun-administrator')
            ->assertOk()
            ->assertSeeInOrder([
                'Daftar administrator',
            '1 admin aktif',
                'Admin Utama',
                'admin-utama@example.com',
                'Perlu menambahkan admin?',
            ])
            ->assertDontSee('Pengguna Publik')
            ->assertSee('x-data="{ createFormOpen: false }"', false)
            ->assertSee('x-show="createFormOpen"', false)
            ->assertSee('x-cloak', false)
            ->assertSee('x-on:click="createFormOpen = true"', false);

        Livewire::test(CreateAdminAccount::class)
            ->assertSee('Konfirmasi password')
            ->set('data.name', 'Administrator Baru')
            ->set('data.email', 'NEW-ADMIN@example.com')
            ->set('data.password', 'new-secure-password-2026')
            ->set('data.password_confirmation', 'new-secure-password-2026')
            ->call('createAccount')
            ->assertHasNoErrors()
            ->assertSee('new-admin@example.com')
            ->assertDispatched('admin-account-created');

        $newAdmin = User::where('email', 'new-admin@example.com')->firstOrFail();

        $this->assertSame('Administrator Baru', $newAdmin->name);
        $this->assertSame('admin', $newAdmin->role);
        $this->assertTrue(Hash::check('new-secure-password-2026', $newAdmin->password));
        $this->assertDatabaseHas('activity_logs', [
            'actor_id' => $admin->id,
            'event' => 'created',
            'subject_type' => 'administrator',
            'subject_label' => 'Administrator Baru',
        ]);
    }

    public function test_admin_account_form_rejects_duplicate_email_and_mismatched_password(): void
    {
        User::factory()->create([
            'email' => 'existing-admin@example.com',
            'role' => 'admin',
        ]);

        Livewire::test(CreateAdminAccount::class)
            ->set('data.name', 'Administrator Baru')
            ->set('data.email', 'EXISTING-ADMIN@example.com')
            ->set('data.password', 'new-secure-password-2026')
            ->set('data.password_confirmation', 'different-secure-password')
            ->call('createAccount')
            ->assertHasErrors([
                'data.email',
                'data.password',
            ]);

        $this->assertDatabaseCount('users', 1);
    }
}
