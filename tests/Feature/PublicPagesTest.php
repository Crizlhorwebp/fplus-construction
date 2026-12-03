<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\FplusCatalog;
use Database\Seeders\GwapoStorefrontSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_original_gwapo_sections_and_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('F+ CONSTRUCTION', false);
        $response->assertSee('Engineering', false);
        $response->assertSee('DIRECT ILOILO YARD DISPATCH · WOOCOMMERCE LIVE', false);
        $response->assertSee('gwapo/style.css', false);
        $response->assertSee('gwapo/css/gwapo-custom.css', false);
        $response->assertSee('gwapo/design/final.css', false);
        $response->assertSee('gwapo/design/experience-v2.js', false);
        $response->assertSee('Client Portal', false);
    }

    public function test_public_storefront_and_info_pages_render_original_gwapo_templates(): void
    {
        $this->seed(GwapoStorefrontSeeder::class);

        $this->get('/services')
            ->assertStatus(200)
            ->assertSee('Specialized', false)
            ->assertSee('Initiate Your Build or Supply Order.', false);

        $this->get('/shop')
            ->assertStatus(200)
            ->assertSee('Construction Supply &amp; Aggregates Catalog.', false)
            ->assertSee('Portland Cement (Type 1) - 40kg Bag', false)
            ->assertSee('Deformed Steel Bar 16mm x 6m Grade 40', false);

        $this->get('/product/portland-cement-type-1-40kg-bag')
            ->assertStatus(200)
            ->assertSee('Portland Cement (Type 1) - 40kg Bag', false)
            ->assertSee('Add to cart', false);

        $this->get('/product/construction-development-services')
            ->assertStatus(200)
            ->assertSee('Construction &amp; Development Services', false)
            ->assertSee('Residential Construction', false)
            ->assertSee('Commercial Building', false)
            ->assertSee('Renovation &amp; Remodeling', false)
            ->assertSee('Architectural &amp; Civil Works', false)
            ->assertSee('Project Management', false)
            ->assertSee('RSDTL-CONST', false);

        $this->get('/cart')
            ->assertStatus(200)
            ->assertSee('Your Requisition Cart.', false)
            ->assertSee('Your cart is currently empty.', false);

        $this->get('/checkout')
            ->assertStatus(200)
            ->assertSee('Finalize Material Order.', false);

        $this->get('/my-account')
            ->assertStatus(200)
            ->assertSee('Client Authentication &amp; Dispatch Hub.', false)
            ->assertSee('Unified Architectural &amp; Supply Access', false);

        $this->get('/privacy-policy')
            ->assertStatus(200)
            ->assertSee('Who we are', false);

        $this->get('/refund_returns')
            ->assertStatus(200)
            ->assertSee('Refund and Returns Policy', false);
    }

    public function test_custom_404_page_matches_original_gwapo_template(): void
    {
        $response = $this->get('/route-does-not-exist-anywhere');

        $response->assertStatus(404);
        $response->assertSee('Blueprint or Page Not Found', false);
        $response->assertSee('STATUS 404 · COORDINATE NOT FOUND', false);
    }

    public function test_mysql_seeder_populates_exact_gwapo_records(): void
    {
        $this->seed(GwapoStorefrontSeeder::class);

        $this->assertDatabaseHas('storefront_products', ['id' => 56, 'slug' => 'portland-cement-type-1-40kg-bag']);
        $this->assertDatabaseHas('storefront_products', ['id' => 96, 'product_type' => 'variable']);
        $this->assertDatabaseHas('storefront_product_variations', ['id' => 99, 'sku' => 'REVO&REMOD-CONST']);
        $this->assertDatabaseHas('storefront_orders', ['id' => 79, 'billing_email' => 'poorkandbeans@gmail.com']);
        $this->assertDatabaseHas('storefront_orders', ['id' => 104, 'total_amount' => 9250.00]);
        $this->assertDatabaseHas('storefront_orders', ['id' => 109, 'billing_email' => 'crizlhorfernando@gmail.com']);
        $this->assertDatabaseHas('service_inquiries', ['id' => 110, 'client_name' => 'Engr. Roberto Delgado']);
        $this->assertDatabaseHas('service_inquiries', ['id' => 114, 'client_email' => 'crizlhorfernando@gmail.com']);
    }

    public function test_header_and_portal_reflect_client_and_admin_states(): void
    {
        $client = User::factory()->client()->create(['name' => 'Elena Reyes', 'first_name' => 'Elena', 'last_name' => 'Reyes']);
        $clientResponse = $this->actingAs($client)->get('/my-account');
        $clientResponse->assertStatus(200);
        $clientResponse->assertSee('Client Requisition &amp; Project Hub.', false);
        $clientResponse->assertDontSee('Executive Operations Console.', false);

        $admin = User::factory()->admin()->create(['name' => 'Engr. Marco Silva']);
        $adminResponse = $this->actingAs($admin)->get('/my-account');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('Admin Console', false);
        $adminResponse->assertSee('Executive Operations Console.', false);
    }

    public function test_ajax_cart_simple_and_variable_workflow(): void
    {
        $addResponse = $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_cart_action',
            'sub_action' => 'add_item',
            'product_id' => 56,
            'quantity' => 3,
        ]);

        $addResponse->assertStatus(200)->assertJsonPath('success', true);
        $itemKey = (string) $addResponse->json('data.cart_item_key');
        $this->assertSame(3, $addResponse->json('data.cart_count'));

        // Variable product variation add-to-cart (ID 96 / Variation 97 = ₱9,000.00)
        $varResponse = $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_cart_action',
            'sub_action' => 'add_item',
            'product_id' => 96,
            'variation_id' => 97,
            'quantity' => 1,
        ]);

        $varResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.cart_count', 4);

        $updateResponse = $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_cart_action',
            'sub_action' => 'update_quantities',
            'quantities' => [$itemKey => 5],
        ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.cart_count', 6);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_cart_action',
            'sub_action' => 'remove_item',
            'cart_item_key' => $itemKey,
            'product_id' => 56,
        ])->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_ajax_inquiry_submission_persists_in_db_and_blocks_admin(): void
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

        $this->assertDatabaseHas('service_inquiries', [
            'client_email' => 'carlos@example.com',
            'project_scope' => 'Residential Construction',
        ]);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)
            ->postJson('/ajax/gwapo', $payload)
            ->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_portal_ajax_register_profile_and_admin_mutations_persist(): void
    {
        $this->seed(RoleSeeder::class);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_register',
            'first_name' => 'Liza',
            'last_name' => 'Santos',
            'email' => 'liza.santos@example.com',
            'phone' => '09171234567',
            'password' => 'secret123',
        ])->assertStatus(200)->assertJsonPath('success', true);

        $this->assertDatabaseHas('users', [
            'email' => 'liza.santos@example.com',
            'first_name' => 'Liza',
            'last_name' => 'Santos',
            'role' => UserRole::CLIENT->value,
        ]);

        // Update delivery profile coordinates
        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_update_profile',
            'first_name' => 'Liza',
            'last_name' => 'Santos',
            'phone' => '09171234567',
            'address_1' => 'Coastal Road Lot 8',
            'city' => 'Dumangas',
            'state' => 'Iloilo',
            'postcode' => '5006',
        ])->assertStatus(200)->assertJsonPath('success', true);

        $this->assertDatabaseHas('users', [
            'email' => 'liza.santos@example.com',
            'billing_address_1' => 'Coastal Road Lot 8',
        ]);

        // Client cannot update products
        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_update_product',
            'product_id' => 56,
            'regular_price' => '260.00',
            'stock_status' => 'instock',
        ])->assertStatus(403);

        $this->post('/my-account/logout')->assertRedirect('/my-account');

        // Admin user authenticates via AJAX login and updates product pricing & order status in MySQL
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

        $this->assertDatabaseHas('storefront_products', [
            'id' => 56,
            'regular_price' => 275.00,
        ]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_update_order_status',
            'order_id' => 79,
            'status' => 'wc-delivery',
        ])->assertStatus(200)->assertJsonPath('success', true);

        $this->assertDatabaseHas('storefront_orders', [
            'id' => 79,
            'status' => 'wc-delivery',
        ]);
    }

    public function test_woocommerce_style_checkout_places_order_in_mysql(): void
    {
        FplusCatalog::addToCart(56, 4);

        $response = $this->post('/checkout', [
            'billing_first_name' => 'Ramon',
            'billing_last_name' => 'Cruz',
            'billing_country' => 'PH',
            'billing_address_1' => 'Brgy. Ermita Highway',
            'billing_city' => 'Dumangas',
            'billing_state' => 'Iloilo',
            'billing_postcode' => '5006',
            'billing_phone' => '09087827867',
            'billing_email' => 'ramon@example.com',
            'payment_method' => 'cod',
        ]);

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('/checkout?order=', $location);

        $confirmResponse = $this->get($location);
        $confirmResponse->assertStatus(200);
        $confirmResponse->assertSee('Thank you. Your order has been received.', false);
        $confirmResponse->assertSee('1,000.00', false);

        $this->assertDatabaseHas('storefront_orders', [
            'billing_email' => 'ramon@example.com',
            'total_amount' => 1000.00,
        ]);
        $this->assertSame(0, FplusCatalog::cartCount());
    }

    public function test_portal_admin_delete_actions_require_admin_and_remove_records(): void
    {
        $this->seed(GwapoStorefrontSeeder::class);

        $client = User::factory()->client()->create();
        $this->actingAs($client);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_product',
            'product_id' => 56,
        ])->assertStatus(403)->assertJsonPath('success', false);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_order',
            'order_id' => 79,
        ])->assertStatus(403)->assertJsonPath('success', false);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_inquiry',
            'inquiry_id' => 110,
        ])->assertStatus(403)->assertJsonPath('success', false);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_product',
            'product_id' => 112,
        ])->assertStatus(200)->assertJsonPath('success', true);
        $this->assertDatabaseMissing('storefront_products', ['id' => 112]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_order',
            'order_id' => 104,
        ])->assertStatus(200)->assertJsonPath('success', true);
        $this->assertDatabaseMissing('storefront_orders', ['id' => 104]);
        $this->assertDatabaseMissing('storefront_order_items', ['order_id' => 104]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_inquiry',
            'inquiry_id' => 114,
        ])->assertStatus(200)->assertJsonPath('success', true);
        $this->assertDatabaseMissing('service_inquiries', ['id' => 114]);
    }

    public function test_portal_admin_undo_actions_restore_deleted_and_updated_records(): void
    {
        $this->seed(GwapoStorefrontSeeder::class);

        $client = User::factory()->client()->create();
        $this->actingAs($client)
            ->postJson('/ajax/gwapo', [
                'action' => 'gwapo_portal_undo_action',
                'undo_type' => 'product',
            ])
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        // Product: update then delete, then undo delete & undo update
        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_update_product',
            'product_id' => 56,
            'regular_price' => '299.00',
            'sale_price' => '',
            'stock_status' => 'outofstock',
        ])->assertStatus(200)->assertJsonPath('data.undo_count', 1);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_product',
            'product_id' => 56,
        ])->assertStatus(200)->assertJsonPath('data.undo_count', 2);
        $this->assertDatabaseMissing('storefront_products', ['id' => 56]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_undo_action',
            'undo_type' => 'product',
        ])->assertStatus(200)->assertJsonPath('success', true)->assertJsonPath('data.undo_count', 1);
        $this->assertDatabaseHas('storefront_products', ['id' => 56, 'regular_price' => 299.00]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_undo_action',
            'undo_type' => 'product',
        ])->assertStatus(200)->assertJsonPath('success', true)->assertJsonPath('data.undo_count', 0);
        $this->assertDatabaseHas('storefront_products', ['id' => 56, 'regular_price' => 250.00, 'in_stock' => true]);

        // Order: delete order #104 (with 2 items) then undo
        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_order',
            'order_id' => 104,
        ])->assertStatus(200)->assertJsonPath('data.undo_count', 1);
        $this->assertDatabaseMissing('storefront_orders', ['id' => 104]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_undo_action',
            'undo_type' => 'order',
        ])->assertStatus(200)->assertJsonPath('success', true)->assertJsonPath('data.undo_count', 0);
        $this->assertDatabaseHas('storefront_orders', ['id' => 104, 'total_amount' => 9250.00]);
        $this->assertDatabaseHas('storefront_order_items', ['order_id' => 104, 'product_id' => 56]);

        // Inquiry: delete #114 then undo
        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_delete_inquiry',
            'inquiry_id' => 114,
        ])->assertStatus(200)->assertJsonPath('data.undo_count', 1);
        $this->assertDatabaseMissing('service_inquiries', ['id' => 114]);

        $this->postJson('/ajax/gwapo', [
            'action' => 'gwapo_portal_undo_action',
            'undo_type' => 'inquiry',
        ])->assertStatus(200)->assertJsonPath('success', true)->assertJsonPath('data.undo_count', 0);
        $this->assertDatabaseHas('service_inquiries', ['id' => 114, 'client_name' => 'Jed Dela Huevo']);
    }
}
