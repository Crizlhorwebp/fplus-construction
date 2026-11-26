<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('first_name', 100)->nullable()->after('name');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->string('billing_address_1', 255)->nullable()->after('address');
            $table->string('billing_city', 100)->nullable()->after('billing_address_1');
            $table->string('billing_state', 100)->nullable()->after('billing_city');
            $table->string('billing_postcode', 20)->nullable()->after('billing_state');
        });

        Schema::create('storefront_products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('product_type', 20)->default('simple');
            $table->string('category', 50)->default('all');
            $table->string('category_label', 100)->default('CONSTRUCTION SUPPLY');
            $table->string('sku', 100)->nullable();
            $table->decimal('regular_price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('price', 12, 2);
            $table->boolean('in_stock')->default(true);
            $table->boolean('is_steel')->default(false);
            $table->string('image');
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->timestamps();
        });

        Schema::create('storefront_product_variations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('storefront_products')->cascadeOnDelete();
            $table->string('attribute_name', 60)->default('SERVICES');
            $table->string('attribute_value', 150);
            $table->string('sku', 100)->nullable();
            $table->decimal('regular_price', 12, 2);
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('price', 12, 2);
            $table->boolean('in_stock')->default(true);
            $table->string('image');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('storefront_orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 40)->default('pending');
            $table->string('currency', 10)->default('PHP');
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_method', 50)->default('cod');
            $table->string('payment_method_title', 150)->default('Cash on delivery');
            $table->string('billing_first_name', 100);
            $table->string('billing_last_name', 100);
            $table->string('billing_company', 150)->nullable();
            $table->string('billing_address_1', 255);
            $table->string('billing_address_2', 255)->nullable();
            $table->string('billing_city', 100);
            $table->string('billing_state', 100)->default('Iloilo');
            $table->string('billing_postcode', 20)->default('5006');
            $table->string('billing_country', 10)->default('PH');
            $table->string('billing_email', 255);
            $table->string('billing_phone', 40)->nullable();
            $table->text('customer_note')->nullable();
            $table->timestamp('placed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('storefront_order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained('storefront_orders')->cascadeOnDelete();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('variation_id')->nullable();
            $table->string('name');
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
        });

        Schema::create('service_inquiries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('client_name', 150);
            $table->string('client_phone', 40);
            $table->string('client_email', 255);
            $table->string('project_scope', 150);
            $table->text('project_notes');
            $table->string('status', 60)->default('Pending Review');
            $table->text('admin_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_inquiries');
        Schema::dropIfExists('storefront_order_items');
        Schema::dropIfExists('storefront_orders');
        Schema::dropIfExists('storefront_product_variations');
        Schema::dropIfExists('storefront_products');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'first_name',
                'last_name',
                'billing_address_1',
                'billing_city',
                'billing_state',
                'billing_postcode',
            ]);
        });
    }
};
