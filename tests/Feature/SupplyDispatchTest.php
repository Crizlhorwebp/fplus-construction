<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Support\FplusCatalog;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GwapoStorefrontSeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SupplyDispatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_populate_categories_and_all_four_products(): void
    {
        $this->seed([CategorySeeder::class, ProductSeeder::class]);

        $this->assertDatabaseHas('categories', ['slug' => 'hydraulic-binders']);
        $this->assertDatabaseHas('categories', ['slug' => 'fine-aggregates']);
        $this->assertDatabaseHas('categories', ['slug' => 'coarse-aggregates']);
        $this->assertDatabaseHas('categories', ['slug' => 'masonry-and-steel']);

        $this->assertDatabaseHas('products', ['sku' => 'ASTM-C150-01', 'price' => 250.00]);
        $this->assertDatabaseHas('products', ['sku' => 'ASTM-C33-SAND', 'price' => 1100.00]);
        $this->assertDatabaseHas('products', ['sku' => 'ASTM-C33-GRVL', 'price' => 1320.00]);
        $this->assertDatabaseHas('products', ['sku' => 'ASTM-A615-16MM', 'price' => 365.00]);
    }

    public function test_material_shop_renders_stock_badges_and_supports_search(): void
    {
        $this->seed([GwapoStorefrontSeeder::class, CategorySeeder::class, ProductSeeder::class]);

        $this->get(route('shop.index'))
            ->assertStatus(200)
            ->assertSee('Portland Cement (Type 1) - 40kg Bag', false)
            ->assertSee('Deformed Steel Bar 16mm x 6m Grade 40', false)
            ->assertSee('IN STOCK (850)', false);

        $this->get(route('shop.index', ['search' => 'Gravel']))
            ->assertStatus(200)
            ->assertSee('Crushed Gravel', false)
            ->assertDontSee('Portland Cement (Type 1) - 40kg Bag', false);
    }

    public function test_cart_supports_update_and_clear_cart(): void
    {
        $this->seed([GwapoStorefrontSeeder::class]);
        FplusCatalog::addToCart(56, 2);

        $cartItems = FplusCatalog::cartItems();
        $key = $cartItems[0]['key'];

        $this->get(route('cart.index', [
            'update_cart' => 'Update cart',
            'cart' => [$key => ['qty' => 5]],
        ]))->assertRedirect(route('cart.index'));

        $this->assertSame(5, FplusCatalog::cartCount());

        $this->get(route('cart.index', ['clear_cart' => 1]))
            ->assertRedirect(route('cart.index'));

        $this->assertSame(0, FplusCatalog::cartCount());
    }

    public function test_checkout_supports_gcash_qr_proof_and_syncs_dispatch_order_and_stock(): void
    {
        Storage::fake('public');
        $this->seed([GwapoStorefrontSeeder::class, CategorySeeder::class, ProductSeeder::class]);

        $product = Product::where('slug', 'portland-cement-type-1-40kg-bag')->firstOrFail();
        $initialStock = $product->stock_qty;

        FplusCatalog::addToCart(56, 4);

        $this->get(route('checkout.index'))
            ->assertStatus(200)
            ->assertSee('assets/payments/gcash-qr.jpg', false)
            ->assertSee('Bank Transfer (BDO Unibank)', false)
            ->assertSee('Panay Island Province', false);

        $response = $this->post(route('checkout.store'), [
            'billing_first_name' => 'Juan',
            'billing_last_name' => 'Dela Cruz',
            'billing_country' => 'PH',
            'billing_address_1' => 'Brgy. Ermita',
            'billing_city' => 'Dumangas',
            'billing_state' => 'Iloilo',
            'billing_postcode' => '5006',
            'billing_phone' => '09171234567',
            'billing_email' => 'juan@example.com',
            'payment_method' => 'gcash',
            'payment_proof' => UploadedFile::fake()->image('gcash.jpg'),
        ]);

        $response->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('gcash', $order->payment_method);
        $this->assertNotNull($order->payment_proof_path);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 4,
        ]);
        $this->assertSame($initialStock - 4, $product->fresh()->stock_qty);
    }
}
