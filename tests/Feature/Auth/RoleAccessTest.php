<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_visiting_admin_portal_is_redirected_to_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/login');
    }

    public function test_client_user_cannot_access_admin_portal(): void
    {
        $client = User::factory()->client()->create();

        $response = $this->actingAs($client)->get('/admin');

        $response->assertStatus(403);
    }

    public function test_staff_user_cannot_access_admin_portal(): void
    {
        $staff = User::factory()->staff()->create();

        $response = $this->actingAs($staff)->get('/admin');

        $response->assertStatus(403);
    }

    public function test_active_admin_user_can_access_admin_portal(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Admin Portal');
    }

    public function test_inactive_admin_user_cannot_access_admin_portal(): void
    {
        $admin = User::factory()->admin()->inactive()->create();

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(403);
    }

    public function test_registered_users_are_assigned_the_client_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/register', [
            'name' => 'Maria Clara',
            'email' => 'maria@example.com',
            'phone' => '09181234567',
            'company_name' => 'Iloilo Builders',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'maria@example.com')->firstOrFail();

        $this->assertSame(UserRole::CLIENT, $user->role);
        $this->assertTrue($user->isClient());
        $this->assertTrue($user->is_active);
        $this->assertSame('09181234567', $user->phone);
        $this->assertSame('Iloilo Builders', $user->company_name);
    }

    public function test_database_seeder_is_idempotent_and_creates_roles_and_admin_account(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, Role::count());
        $this->assertSame(3, User::count());

        $this->assertDatabaseHas('roles', ['slug' => 'admin']);
        $this->assertDatabaseHas('roles', ['slug' => 'staff']);
        $this->assertDatabaseHas('roles', ['slug' => 'client']);

        $admin = User::where('email', 'admin@fplus.ph')->firstOrFail();
        $this->assertSame(UserRole::ADMIN, $admin->role);
        $this->assertTrue($admin->isAdmin());
        $this->assertNotNull($admin->role_id);
    }
}
