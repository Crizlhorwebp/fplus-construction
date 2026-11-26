<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\FplusCatalog;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_final_checkpoint_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('F+ CONSTRUCTION', false);
        $response->assertSee('gwapo/css/gwapo-custom.css', false);
        $response->assertSee('Client Portal', false);
    }

    public function test_public_storefront_and_info_pages_return_ok(): void
    {
        $this->get('/services')->assertStatus(200)->assertSee('Residential Construction', false);
        $this->get('/shop')->assertStatus(200)->assertSee('Portland Cement (Type 1)', false);
        $this->get('/product/portland-cement-type-1-40kg-bag')->assertStatus(200)->assertSee('ASTM-C150-01', false);
        $this->get('/product/construction-development-services')->assertStatus(200)->assertSee('RSDTL-CONST', false);
        $this->get('/cart')->assertStatus(200)->assertSee('Material Requisition Cart', false);
        $this->get('/checkout')->assertStatus(200)->assertSee('Requisition Checkout', false);
        $this->get('/my-account')->assertStatus(200)->assertSee('Client Dossier &amp; Operations Portal', false);
        $this->get('/privacy-policy')->assertStatus(200)->assertSee('Privacy Policy &amp; Client Data Handling', false);
    }

    public function test_custom_404_page_renders(): void
    {
        $response = $this->get('/route-does-not-exist-anywhere');

        $response->assertStatus(404);
        $response->assertSee('Blueprint Missing or Relocated', false);
    }

    public function test_header_and_portal_reflect_client_and_admin_states(): void
    {
        $client = User::factory()->client()->create(['name' => 'Elena Reyes']);
        $clientResponse = $this->actingAs($client)->get('/my-account');
        $clientResponse->assertStatus(200);
        $clientResponse->assertSee('Welcome back, Elena', false);
        $clientResponse->assertDontSee('Executive Operations Console', false);

        $admin = User::factory()->admin()->create(['name' => 'Engr. Marco Silva']);
        $adminResponse = $this->actingAs($admin)->get('/my-account');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Admin Console', false);
        $adminResponse->assertSee('F+ Yard &amp; Engineering Command', false);
    }

    public function test_ajax_cart_add_update_and_remove_workflow(): void
    {
        $addResponse = $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_cart_action',
            'sub_action' => 'add_item',
            'product_id' => 56,
            'quantity' => 3,
        ]);

        $addResponse->assertStatus(200)->assertJsonPath('success', true);
        $itemKey = (string) $addResponse->json('data.cart_item_key');
        $this->assertNotSame('', $itemKey);
        $this->assertSame(3, $addResponse->json('data.cart_count'));

        $updateResponse = $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_cart_action',
            'sub_action' => 'update_quantities',
            'quantities' => [$itemKey => 5],
        ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.cart_count', 5);

        $removeResponse = $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_cart_action',
            'sub_action' => 'remove_item',
            'cart_item_key' => $itemKey,
            'product_id' => 56,
        ]);

        $removeResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.is_empty', true)
            ->assertJsonPath('data.cart_count', 0);
    }

    public function test_ajax_inquiry_submission_accepts_client_and_blocks_admin(): void
    {
        $payload = [
            'action' => 'gwapo_submit_inquiry',
            'client_name' => 'Carlos Mendoza',
            'client_phone' => '09087827867',
            'client_email' => 'carlos@example.com',
            'project_scope' => 'Residential Construction',
            'project_notes' => '2-storey residence with roof deck in Dumangas.',
        ];

        $this->postJson('/ajax/gwapo', $payload)
            ->assertStatus(200)
            ->assertJsonPath('success', true);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->postJson('/ajax/gwapo', $payload)
            ->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_portal_ajax_register_login_and_admin_guard(): void
    {
        $this->seed(RoleSeeder::class);

        $registerResponse = $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_register',
            'first_name' => 'Liza',
            'last_name' => 'Santos',
            'email' => 'liza.santos@example.com',
            'phone' => '09171234567',
            'password' => 'secret123',
        ]);

        $registerResponse->assertStatus(200)->assertJsonPath('success', true);
        $this->assertDatabaseHas('users', [
            'email' => 'liza.santos@example.com',
            'role' => UserRole::CLIENT->value,
        ]);

        // Client cannot update products
        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_update_product',
            'product_id' => 56,
            'regular_price' => '260.00',
            'stock_status' => 'instock',
        ])->assertStatus(403);

        $this->post('/my-account/logout')->assertRedirect('/my-account');

        // Inactive user is blocked from AJAX portal login
        $inactive = User::factory()->client()->inactive()->create([
            'email' => 'blocked@example.com',
            'password' => bcrypt('password123'),
        ]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_login',
            'username' => $inactive->email,
            'password' => 'password123',
        ])->assertStatus(200)->assertJsonPath('success', false);

        // Admin user authenticates via AJAX login and updates product pricing
        $admin = User::factory()->admin()->create([
            'email' => 'boss@example.com',
            'password' => bcrypt('adminpass99'),
        ]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_login',
            'username' => $admin->email,
            'password' => 'adminpass99',
        ])->assertStatus(200)->assertJsonPath('success', true)->assertJsonPath('data.is_admin', true);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_update_product',
            'product_id' => 56,
            'regular_price' => '275.00',
            'sale_price' => '',
            'stock_status' => 'instock',
        ])->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_checkout_places_order_and_renders_confirmation(): void
    {
        FplusCatalog::addToCart(56, 4);

        $response = $this->post('/checkout', [
            'customer_name' => 'Ramon Cruz',
            'customer_email' => 'ramon@example.com',
            'customer_phone' => '09087827867',
            'delivery_address' => 'Brgy. Ermita Highway',
            'city' => 'Dumangas',
            'payment_method' => 'Cash on Delivery (Dump Truck Yard Dispatch)',
        ]);

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('/checkout?order=', $location);

        $confirmResponse = $this->get($location);
        $confirmResponse->assertStatus(200);
        $confirmResponse->assertSee('Requisition Order Confirmed', false);
        $confirmResponse->assertSee('Ramon Cruz', false);
        $this->assertSame(0, FplusCatalog::cartCount());
    }
}
