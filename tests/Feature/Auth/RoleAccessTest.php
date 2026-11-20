<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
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

    public function test_inactive_user_cannot_log_in(): void
    {
        $inactive = User::factory()->client()->inactive()->create();

        $response = $this->post('/login', [
            'email' => $inactive->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_deactivated_authenticated_user_is_logged_out_on_dashboard(): void
    {
        $user = User::factory()->client()->inactive()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
    }

    public function test_role_middleware_enforces_allowed_roles_and_active_status(): void
    {
        Route::middleware(['web', 'auth', 'role:admin,staff'])->get('/_test/staff-area', fn () => response('ok'));

        $this->get('/_test/staff-area')->assertRedirect('/login');

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/_test/staff-area')->assertOk()->assertSee('ok');

        $staff = User::factory()->staff()->create();
        $this->actingAs($staff)->get('/_test/staff-area')->assertOk()->assertSee('ok');

        $client = User::factory()->client()->create();
        $this->actingAs($client)->get('/_test/staff-area')->assertStatus(403);

        $inactiveStaff = User::factory()->staff()->inactive()->create();
        $this->actingAs($inactiveStaff)->get('/_test/staff-area')->assertStatus(403);
    }

    public function test_user_model_sets_defaults_and_syncs_role_id_on_create_and_update(): void
    {
        $this->seed(RoleSeeder::class);

        $user = User::create([
            'name' => 'Default User',
            'email' => 'default@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->assertTrue($user->is_active);
        $this->assertSame(UserRole::CLIENT, $user->role);
        $this->assertSame(Role::where('slug', 'client')->value('id'), $user->role_id);

        $user->update(['role' => UserRole::STAFF]);

        $this->assertSame(Role::where('slug', 'staff')->value('id'), $user->fresh()->role_id);
    }

    public function test_authenticated_user_can_update_construction_profile_fields(): void
    {
        $user = User::factory()->client()->create();

        $response = $this->actingAs($user)->patch('/profile', [
            'name' => 'Updated Contractor',
            'email' => $user->email,
            'phone' => '+63 918 933 8813',
            'company_name' => 'Ermita Builders Corp.',
            'address' => 'Brgy. Ermita, Dumangas, Iloilo',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profile');

        $user->refresh();
        $this->assertSame('Updated Contractor', $user->name);
        $this->assertSame('+63 918 933 8813', $user->phone);
        $this->assertSame('Ermita Builders Corp.', $user->company_name);
        $this->assertSame('Brgy. Ermita, Dumangas, Iloilo', $user->address);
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
