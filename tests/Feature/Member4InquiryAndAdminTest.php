<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Inquiry;
use App\Models\StorefrontOrder;
use App\Models\StorefrontProduct;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Member4InquiryAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_inquiry_page_renders_with_estimator(): void
    {
        $response = $this->get('/inquiry');

        $response->assertStatus(200);
        $response->assertSee('Construction Cost Calculator');
        $response->assertSee('Request a Project Quote');
    }

    public function test_inquiry_submission_validates_and_persists_with_estimate(): void
    {
        $invalid = $this->post('/inquiry', [
            'client_name' => '',
            'client_email' => 'not-an-email',
            'service_type' => 'InvalidType',
        ]);

        $invalid->assertSessionHasErrors([
            'client_name',
            'client_email',
            'client_phone',
            'service_type',
            'project_details',
        ]);

        $valid = $this->post('/inquiry', [
            'client_name' => 'Maria Santos',
            'client_email' => 'maria@example.com',
            'client_phone' => '09171234567',
            'service_type' => 'Residential',
            'project_details' => '2-storey residence in Dumangas, Iloilo.',
            'floor_area' => 100,
            'finish_tier' => 'Deluxe',
        ]);

        $valid->assertRedirect('/inquiry');
        $valid->assertSessionHas('inquiry_success');

        $this->assertDatabaseHas('inquiries', [
            'client_name' => 'Maria Santos',
            'client_email' => 'maria@example.com',
            'service_type' => 'Residential',
            'finish_tier' => 'Deluxe',
            'estimated_cost' => 2500000.00,
            'status' => 'New',
        ]);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $client = User::factory()->create([
            'role' => UserRole::CLIENT,
            'is_active' => true,
        ]);

        $this->actingAs($client)->get('/admin')->assertStatus(403);
        $this->actingAs($client)->get('/admin/inquiries')->assertStatus(403);
        $this->actingAs($client)->get('/admin/orders')->assertStatus(403);
        $this->actingAs($client)->get('/admin/catalog')->assertStatus(403);
    }

    public function test_admin_can_manage_inquiries_orders_and_catalog(): void
    {
        $admin = User::factory()->create([
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        $inquiry = Inquiry::create([
            'client_name' => 'Carlos Reyes',
            'client_email' => 'carlos@example.com',
            'client_phone' => '09181112222',
            'service_type' => 'Commercial',
            'project_details' => 'Warehouse expansion project in Iloilo.',
            'status' => 'New',
        ]);

        $order = StorefrontOrder::create([
            'status' => 'pending',
            'currency' => 'PHP',
            'total_amount' => 15000,
            'payment_method' => 'cod',
            'payment_method_title' => 'Cash on delivery',
            'billing_first_name' => 'Juan',
            'billing_last_name' => 'Dela Cruz',
            'billing_address_1' => 'Barangay Ermita',
            'billing_city' => 'Dumangas',
            'billing_state' => 'Iloilo',
            'billing_postcode' => '5006',
            'billing_country' => 'PH',
            'billing_email' => 'juan@example.com',
            'placed_at' => now(),
        ]);

        $this->actingAs($admin)->get('/admin')->assertStatus(200);

        $this->actingAs($admin)->patch("/admin/inquiries/{$inquiry->id}", [
            'status' => 'Quoted',
            'admin_notes' => 'Sent initial BOQ.',
        ])->assertRedirect('/admin/inquiries');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'Quoted',
            'admin_notes' => 'Sent initial BOQ.',
        ]);

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}", [
            'status' => 'Out for Delivery',
        ])->assertRedirect('/admin/orders');

        $this->assertDatabaseHas('storefront_orders', [
            'id' => $order->id,
            'status' => 'wc-delivery',
        ]);

        $this->actingAs($admin)->post('/admin/catalog', [
            'name' => 'Test Deformed Rebar 12mm',
            'category' => 'steel',
            'regular_price' => 285.00,
            'in_stock' => '1',
        ])->assertRedirect('/admin/catalog');

        $product = StorefrontProduct::where('name', 'Test Deformed Rebar 12mm')->firstOrFail();

        $this->actingAs($admin)->patch("/admin/catalog/{$product->id}", [
            'name' => 'Test Deformed Rebar 12mm Updated',
            'category' => 'steel',
            'regular_price' => 295.00,
            'in_stock' => '1',
        ])->assertRedirect('/admin/catalog');

        $this->assertDatabaseHas('storefront_products', [
            'id' => $product->id,
            'name' => 'Test Deformed Rebar 12mm Updated',
            'price' => 295.00,
        ]);

        $this->actingAs($admin)->delete("/admin/catalog/{$product->id}")
            ->assertRedirect('/admin/catalog');

        $this->assertDatabaseMissing('storefront_products', [
            'id' => $product->id,
        ]);
    }
}
