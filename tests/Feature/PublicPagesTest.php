<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_fplus_construction_landing_page_with_navigation_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('F+');
        $response->assertSee('Engineering');
        $response->assertSee('Interactive BOQ Cost Estimator');
        $response->assertSee('ILOILO FIELD');
        $response->assertSee(route('shop.index'));
        $response->assertSee(route('services.index'));
        $response->assertSee(route('cart.index'));
        $response->assertSee(route('login'));
    }

    public function test_authenticated_users_see_portal_links_on_homepage(): void
    {
        $client = User::factory()->client()->create();
        $clientResponse = $this->actingAs($client)->get('/');
        $clientResponse->assertOk();
        $clientResponse->assertSee('Dashboard');
        $clientResponse->assertSee(route('dashboard'));

        $admin = User::factory()->admin()->create();
        $adminResponse = $this->actingAs($admin)->get('/');
        $adminResponse->assertOk();
        $adminResponse->assertSee('Admin Portal');
        $adminResponse->assertSee(route('admin.dashboard'));
    }

    public function test_shop_page_renders_material_catalog_shell(): void
    {
        $response = $this->get('/shop');

        $response->assertStatus(200);
        $response->assertSee('Portland Cement');
        $response->assertSee('Washed River Sand');
        $response->assertSee('Crushed Gravel');
    }

    public function test_cart_page_renders_dispatch_cart_shell(): void
    {
        $response = $this->get('/cart');

        $response->assertStatus(200);
        $response->assertSee('Dispatch Cart');
    }

    public function test_services_page_renders_services_and_prefills_boq_estimate_query_params(): void
    {
        $response = $this->get('/services?area=200&stories=2&tier=2&budget=7200000');

        $response->assertStatus(200);
        $response->assertSee('Residential Construction');
        $response->assertSee('Request Engineering Review');
        $response->assertSee('200');
        $response->assertSee('7,200,000');
        $response->assertSee('7200000');
    }
}
