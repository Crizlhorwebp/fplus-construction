<?php

namespace App\Support;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ServiceInquiry;
use App\Models\StorefrontOrder;
use App\Models\StorefrontOrderItem;
use App\Models\StorefrontProduct;
use App\Models\StorefrontProductVariation;
use App\Models\User;
use Database\Seeders\GwapoStorefrontSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class FplusCatalog
{
    /**
     * Ensure storefront tables are seeded once in fresh databases (tests/installs).
     */
    public static function ensureSeeded(): void
    {
        if (StorefrontProduct::count() === 0) {
            (new GwapoStorefrontSeeder)->run();
        }
    }

    /**
     * Format a StorefrontProduct model (with its variations) to array.
     *
     * @return array<string, mixed>
     */
    private static function formatProduct(StorefrontProduct $product): array
    {
        return [
            'id' => (int) $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'product_type' => $product->product_type,
            'category' => $product->category,
            'category_label' => $product->category_label,
            'sku' => $product->sku,
            'regular_price' => (float) $product->regular_price,
            'sale_price' => $product->sale_price !== null ? (float) $product->sale_price : null,
            'price' => (float) $product->price,
            'in_stock' => (bool) $product->in_stock,
            'is_service' => $product->product_type === 'variable' || $product->category === 'service',
            'is_steel' => (bool) $product->is_steel,
            'image' => $product->image,
            'short_description' => $product->short_description,
            'description' => $product->description,
            'variations' => $product->variations->map(fn (StorefrontProductVariation $v): array => [
                'id' => (int) $v->id,
                'product_id' => (int) $v->product_id,
                'attribute_name' => $v->attribute_name,
                'attribute_value' => $v->attribute_value,
                'sku' => $v->sku,
                'regular_price' => (float) $v->regular_price,
                'sale_price' => $v->sale_price !== null ? (float) $v->sale_price : null,
                'price' => (float) $v->price,
                'in_stock' => (bool) $v->in_stock,
                'image' => $v->image,
                'description' => $v->description,
            ])->all(),
        ];
    }

    /**
     * Return all storefront products indexed by numeric ID.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function allProducts(string $orderBy = 'id'): array
    {
        self::ensureSeeded();

        $query = StorefrontProduct::with('variations');
        $query = $orderBy === 'title' ? $query->orderBy('name') : $query->orderBy('id');

        $result = [];
        foreach ($query->get() as $product) {
            $result[(int) $product->id] = self::formatProduct($product);
        }

        return $result;
    }

    /**
     * Return material products only (excluding Construction & Development Services ID 96).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function materials(): array
    {
        self::ensureSeeded();

        return StorefrontProduct::with('variations')
            ->where('id', '!=', 96)
            ->where('category', '!=', 'service')
            ->orderBy('id')
            ->get()
            ->map(fn (StorefrontProduct $p): array => self::formatProduct($p))
            ->values()
            ->all();
    }

    /**
     * Find a single product or service by URL slug.
     *
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        self::ensureSeeded();

        $product = StorefrontProduct::with('variations')->where('slug', $slug)->first();

        return $product ? self::formatProduct($product) : null;
    }

    /**
     * Find a single product by numeric ID.
     *
     * @return array<string, mixed>|null
     */
    public static function findById(int $id): ?array
    {
        self::ensureSeeded();

        $product = StorefrontProduct::with('variations')->find($id);

        return $product ? self::formatProduct($product) : null;
    }

    /**
     * Update an existing product's pricing and stock status in MySQL.
     *
     * @return array<string, mixed>|null
     */
    public static function updateProduct(int $id, string $regularPrice, string $salePrice, string $stockStatus): ?array
    {
        self::ensureSeeded();

        $product = StorefrontProduct::with('variations')->find($id);
        if (! $product) {
            return null;
        }

        $reg = is_numeric($regularPrice) ? (float) $regularPrice : (float) $product->regular_price;
        $sale = ($salePrice !== '' && is_numeric($salePrice)) ? (float) $salePrice : null;

        self::pushUndoEntry('product', [
            'op' => 'update_product',
            'id' => $id,
            'before' => [
                'regular_price' => $product->regular_price,
                'sale_price' => $product->sale_price,
                'price' => $product->price,
                'in_stock' => $product->in_stock,
            ],
        ]);

        $product->update([
            'regular_price' => $reg,
            'sale_price' => $sale,
            'price' => $sale !== null ? $sale : $reg,
            'in_stock' => $stockStatus === 'instock',
        ]);

        return self::formatProduct($product->fresh('variations'));
    }

    /**
     * Delete a product and its variations from the MySQL catalog.
     */
    public static function deleteProduct(int $id): bool
    {
        self::ensureSeeded();

        $product = StorefrontProduct::with('variations')->find($id);
        if (! $product) {
            return false;
        }

        self::pushUndoEntry('product', [
            'op' => 'delete_product',
            'product' => $product->getAttributes(),
            'variations' => $product->variations->map(fn (StorefrontProductVariation $v): array => $v->getAttributes())->all(),
        ]);

        $product->delete();
        self::removeFromCart(null, $id);

        return true;
    }

    /**
     * Add a new material product to the MySQL catalog.
     *
     * @return array<string, mixed>
     */
    public static function addProduct(string $title, float $price, string $stockStatus, string $description = ''): array
    {
        self::ensureSeeded();

        $baseSlug = Str::slug($title) ?: 'construction-material';
        $slug = $baseSlug;
        $suffix = 2;
        while (StorefrontProduct::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        $lower = strtolower($title);
        $category = 'all';
        $categoryLabel = 'CONSTRUCTION SUPPLY';
        $image = 'uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png';
        $isSteel = false;

        if (str_contains($lower, 'cement')) {
            $category = 'cement';
            $categoryLabel = 'CEMENT & BINDERS';
            $image = 'uploads/2026/08/785200385_1581042726990281_5256494918180385780_n.jpg';
        } elseif (str_contains($lower, 'sand')) {
            $category = 'sand';
            $categoryLabel = 'AGGREGATES & RIVER SAND';
            $image = 'uploads/2026/08/789561707_2990555297952245_4550339633702886744_n.jpg';
        } elseif (str_contains($lower, 'gravel')) {
            $category = 'gravel';
            $categoryLabel = 'AGGREGATES & GRAVEL';
            $image = 'uploads/2026/08/gravel.webp';
        } elseif (str_contains($lower, 'steel') || str_contains($lower, 'rebar')) {
            $category = 'steel';
            $categoryLabel = 'STRUCTURAL STEEL & REBAR';
            $isSteel = true;
        }

        $created = StorefrontProduct::create([
            'name' => $title,
            'slug' => $slug,
            'product_type' => 'simple',
            'category' => $category,
            'category_label' => $categoryLabel,
            'sku' => strtoupper(Str::limit($baseSlug, 12, '')),
            'regular_price' => $price,
            'sale_price' => null,
            'price' => $price,
            'in_stock' => $stockStatus === 'instock',
            'is_steel' => $isSteel,
            'image' => $image,
            'short_description' => null,
            'description' => $description !== '' ? $description : 'PNS and ASTM certified construction materials from F+ Construction Dumangas Yard.',
        ]);

        return self::formatProduct($created->load('variations'));
    }

    /**
     * Current total items count in the session requisition cart.
     */
    public static function cartCount(): int
    {
        $cart = session('gwapo_cart', []);
        $count = 0;

        foreach ($cart as $entry) {
            $qty = is_array($entry) ? (int) ($entry['qty'] ?? 0) : (int) $entry;
            $count += max(0, $qty);
        }

        return $count;
    }

    /**
     * Add an item (simple product or variation) to the session cart.
     *
     * @param  array<string, string>  $attributes
     */
    public static function addToCart(int $productId, int $quantity = 1, int $variationId = 0, array $attributes = []): ?string
    {
        self::ensureSeeded();

        $product = StorefrontProduct::with('variations')->find($productId);
        if (! $product || ! $product->in_stock) {
            return null;
        }

        $resolvedVariationId = $variationId;
        if ($product->product_type === 'variable') {
            $variation = null;
            if ($resolvedVariationId > 0) {
                $variation = $product->variations->firstWhere('id', $resolvedVariationId);
            }
            if (! $variation && ! empty($attributes)) {
                $attrVal = (string) ($attributes['attribute_services'] ?? reset($attributes) ?: '');
                if ($attrVal !== '') {
                    $variation = $product->variations->firstWhere('attribute_value', $attrVal);
                }
            }
            if (! $variation) {
                $variation = $product->variations->first();
            }
            if (! $variation || ! $variation->in_stock) {
                return null;
            }
            $resolvedVariationId = (int) $variation->id;
        } else {
            $resolvedVariationId = 0;
        }

        $key = $resolvedVariationId > 0
            ? 'gw_'.$productId.'_'.$resolvedVariationId
            : 'gw_'.$productId;

        $cart = session('gwapo_cart', []);
        $existingQty = isset($cart[$key])
            ? (is_array($cart[$key]) ? (int) ($cart[$key]['qty'] ?? 0) : (int) $cart[$key])
            : 0;

        $cart[$key] = [
            'product_id' => $productId,
            'variation_id' => $resolvedVariationId,
            'qty' => $existingQty + max(1, $quantity),
        ];

        session(['gwapo_cart' => $cart]);

        return $key;
    }

    /**
     * Remove a cart line item by cart_item_key or product_id.
     */
    public static function removeFromCart(?string $cartKey = null, int $productId = 0): bool
    {
        $cart = session('gwapo_cart', []);
        $removed = false;

        if ($cartKey && isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            $removed = true;
        } elseif ($productId > 0) {
            foreach ($cart as $k => $entry) {
                $entryProdId = is_array($entry) ? (int) ($entry['product_id'] ?? 0) : 0;
                $entryVarId = is_array($entry) ? (int) ($entry['variation_id'] ?? 0) : 0;
                if ($entryProdId === $productId || $entryVarId === $productId || $k === 'gw_'.$productId) {
                    unset($cart[$k]);
                    $removed = true;
                    break;
                }
            }
        }

        session(['gwapo_cart' => $cart]);

        return $removed;
    }

    /**
     * Bulk update quantities in the session cart.
     *
     * @param  array<string, mixed>  $quantities
     */
    public static function updateCartQuantities(array $quantities): void
    {
        $cart = session('gwapo_cart', []);

        foreach ($quantities as $key => $rawQty) {
            if (! isset($cart[$key])) {
                continue;
            }

            $qty = max(0, (int) preg_replace('/[^0-9]/', '', (string) $rawQty));
            if ($qty <= 0) {
                unset($cart[$key]);
            } elseif (is_array($cart[$key])) {
                $cart[$key]['qty'] = $qty;
            } else {
                $cart[$key] = ['product_id' => (int) str_replace('gw_', '', (string) $key), 'variation_id' => 0, 'qty' => $qty];
            }
        }

        session(['gwapo_cart' => $cart]);
    }

    public static function clearCart(): void
    {
        session()->forget('gwapo_cart');
    }

    /**
     * Expanded cart items for Cart & Checkout rendering.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function cartItems(): array
    {
        self::ensureSeeded();

        $cart = session('gwapo_cart', []);
        $items = [];

        foreach ($cart as $key => $entry) {
            if (is_array($entry)) {
                $productId = (int) ($entry['product_id'] ?? 0);
                $variationId = (int) ($entry['variation_id'] ?? 0);
                $qty = (int) ($entry['qty'] ?? 0);
            } else {
                $productId = (int) str_replace('gw_', '', (string) $key);
                $variationId = 0;
                $qty = (int) $entry;
            }

            $product = $productId > 0 ? StorefrontProduct::with('variations')->find($productId) : null;
            if (! $product || $qty <= 0) {
                continue;
            }

            $formatted = self::formatProduct($product);
            $unitPrice = (float) $product->price;
            $displayName = $product->name;
            $displayImage = $product->image;
            $displaySku = $product->sku;
            $variationLabel = null;

            if ($variationId > 0) {
                $variation = $product->variations->firstWhere('id', $variationId);
                if ($variation) {
                    $unitPrice = (float) $variation->price;
                    $displayName = $product->name.' - '.$variation->attribute_value;
                    $displayImage = $variation->image;
                    $displaySku = $variation->sku ?: $displaySku;
                    $variationLabel = $variation->attribute_value;
                }
            }

            $items[] = [
                'key' => (string) $key,
                'product_id' => (int) $product->id,
                'variation_id' => $variationId,
                'variation_label' => $variationLabel,
                'display_name' => $displayName,
                'display_image' => $displayImage,
                'display_sku' => $displaySku,
                'product' => $formatted,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * $qty,
            ];
        }

        return $items;
    }

    public static function cartTotal(): float
    {
        $total = 0.0;
        foreach (self::cartItems() as $item) {
            $total += (float) $item['line_total'];
        }

        return $total;
    }

    /**
     * Format a ServiceInquiry model into portal view array.
     *
     * @return array<string, mixed>
     */
    private static function formatInquiry(ServiceInquiry $inquiry): array
    {
        $dt = $inquiry->submitted_at ?? $inquiry->created_at ?? now();
        $hasWorkflow = Schema::hasTable('project_documents')
            && Schema::hasTable('project_milestones')
            && Schema::hasTable('project_permits');

        if ($hasWorkflow) {
            $inquiry->loadMissing(['documents', 'milestones', 'permits']);
        }

        return [
            'id' => (int) $inquiry->id,
            'user_id' => $inquiry->user_id,
            'client_name' => $inquiry->client_name,
            'client_phone' => $inquiry->client_phone,
            'client_email' => $inquiry->client_email,
            'project_scope' => $inquiry->project_scope,
            'site_location' => $inquiry->site_location,
            'floor_area_sqm' => $inquiry->floor_area_sqm,
            'project_notes' => $inquiry->project_notes,
            'status' => $inquiry->status,
            'admin_notes' => $inquiry->admin_notes ?? '',
            'quoted_amount' => $inquiry->quoted_amount !== null ? (float) $inquiry->quoted_amount : null,
            'inspection_date' => $inquiry->inspection_date?->format('Y-m-d'),
            'client_approved_at' => $inquiry->client_approved_at?->toIso8601String(),
            'progress_percentage' => $hasWorkflow ? $inquiry->progressPercentage() : 0,
            'documents' => $hasWorkflow ? $inquiry->documents->toArray() : [],
            'milestones' => $hasWorkflow ? $inquiry->milestones->toArray() : [],
            'permits' => $hasWorkflow ? $inquiry->permits->toArray() : [],
            'date' => $dt->format('M j, Y · g:i A'),
        ];
    }

    /**
     * Return all service inquiries ordered newest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function inquiries(): array
    {
        self::ensureSeeded();

        return ServiceInquiry::query()
            ->orderByDesc('id')
            ->get()
            ->map(fn (ServiceInquiry $inq): array => self::formatInquiry($inq))
            ->all();
    }

    /**
     * Return inquiries matching an authenticated user's ID or email.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function inquiriesForUser(?User $user): array
    {
        if (! $user) {
            return [];
        }

        self::ensureSeeded();

        return ServiceInquiry::query()
            ->where(function ($q) use ($user): void {
                $q->where('user_id', $user->id)
                    ->orWhereRaw('LOWER(client_email) = ?', [strtolower($user->email)]);
            })
            ->orderByDesc('id')
            ->get()
            ->map(fn (ServiceInquiry $inq): array => self::formatInquiry($inq))
            ->all();
    }

    /**
     * Persist a new inquiry in MySQL.
     *
     * @param  array<string, string>  $data
     * @return array<string, mixed>
     */
    public static function addInquiry(array $data, ?int $userId = null): array
    {
        self::ensureSeeded();

        if ($userId === null) {
            $matchedId = User::whereRaw('LOWER(email) = ?', [strtolower($data['client_email'])])->value('id');
            $userId = $matchedId !== null ? (int) $matchedId : null;
        }

        $record = ServiceInquiry::create([
            'user_id' => $userId,
            'client_name' => $data['client_name'],
            'client_phone' => $data['client_phone'],
            'client_email' => $data['client_email'],
            'project_scope' => $data['project_scope'],
            'site_location' => $data['site_location'] ?? null,
            'floor_area_sqm' => isset($data['floor_area_sqm']) && $data['floor_area_sqm'] !== '' ? (int) $data['floor_area_sqm'] : null,
            'project_notes' => $data['project_notes'],
            'status' => 'Pending Review',
            'admin_notes' => '',
            'submitted_at' => now(),
        ]);

        if (Schema::hasTable('project_permits') && Schema::hasTable('project_milestones')) {
            $record->ensureWorkflowInitialized();
        }

        return self::formatInquiry($record);
    }

    public static function updateInquiry(int $inquiryId, string $status, string $adminNotes): bool
    {
        self::ensureSeeded();

        $inquiry = ServiceInquiry::find($inquiryId);
        if (! $inquiry) {
            return false;
        }

        self::pushUndoEntry('inquiry', [
            'op' => 'update_inquiry',
            'id' => $inquiryId,
            'before' => [
                'status' => $inquiry->status,
                'admin_notes' => $inquiry->admin_notes,
            ],
        ]);

        $inquiry->update([
            'status' => $status,
            'admin_notes' => $adminNotes,
        ]);

        return true;
    }

    /**
     * Delete a service inquiry record from MySQL.
     */
    public static function deleteInquiry(int $inquiryId): bool
    {
        self::ensureSeeded();

        $inquiry = ServiceInquiry::find($inquiryId);
        if (! $inquiry) {
            return false;
        }

        self::pushUndoEntry('inquiry', [
            'op' => 'delete_inquiry',
            'inquiry' => $inquiry->getAttributes(),
        ]);

        $inquiry->delete();

        return true;
    }

    public static function statusMeta(string $status): array
    {
        $clean = str_replace('wc-', '', strtolower($status));

        return match ($clean) {
            'processing' => ['is-processing', 'Processing & Batching'],
            'delivery', 'on-hold' => ['is-delivery', 'Out for Delivery'],
            'completed' => ['is-completed', 'Completed / Delivered'],
            'cancelled' => ['is-cancelled', 'Cancelled'],
            default => ['is-pending', 'Pending Verification'],
        };
    }

    /**
     * Format a StorefrontOrder model into portal/checkout view array.
     *
     * @return array<string, mixed>
     */
    public static function formatOrder(StorefrontOrder $order): array
    {
        $dt = $order->placed_at ?? $order->created_at ?? now();
        [$badgeClass, $badgeLabel] = self::statusMeta($order->status);

        $addressParts = array_filter([
            $order->billing_address_1,
            $order->billing_address_2,
            $order->billing_city,
            trim($order->billing_state.' '.$order->billing_postcode),
        ]);

        $items = $order->items->map(fn ($item): array => [
            'name' => $item->name,
            'qty' => (int) $item->quantity,
            'price' => '₱'.number_format((float) $item->unit_price, 2),
            'total' => '₱'.number_format((float) $item->line_total, 2),
        ])->all();

        $summaryParts = array_map(fn (array $it): string => $it['qty'].'x '.$it['name'], $items);

        return [
            'id' => (int) $order->id,
            'user_id' => $order->user_id,
            'date' => $dt->format('F j, Y'),
            'date_short' => $dt->format('M j, Y · g:i A'),
            'status' => $order->status,
            'badge_class' => $badgeClass,
            'status_label' => $badgeLabel,
            'total' => (float) $order->total_amount,
            'total_formatted' => '₱'.number_format((float) $order->total_amount, 2),
            'customer_name' => trim($order->billing_first_name.' '.$order->billing_last_name),
            'customer_email' => $order->billing_email,
            'customer_phone' => $order->billing_phone ?? '',
            'shipping_address' => implode(', ', $addressParts),
            'shipping_city' => $order->billing_city,
            'payment_method' => $order->payment_method_title,
            'customer_note' => $order->customer_note ?? '',
            'items' => $items,
            'items_summary' => implode(', ', $summaryParts),
        ];
    }

    /**
     * Return all storefront orders ordered newest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function orders(): array
    {
        self::ensureSeeded();

        return StorefrontOrder::with('items')
            ->orderByDesc('id')
            ->get()
            ->map(fn (StorefrontOrder $order): array => self::formatOrder($order))
            ->all();
    }

    /**
     * Return orders matching an authenticated user's ID or email.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function ordersForUser(?User $user): array
    {
        if (! $user) {
            return [];
        }

        self::ensureSeeded();

        return StorefrontOrder::with('items')
            ->where(function ($q) use ($user): void {
                $q->where('user_id', $user->id)
                    ->orWhereRaw('LOWER(billing_email) = ?', [strtolower($user->email)]);
            })
            ->orderByDesc('id')
            ->get()
            ->map(fn (StorefrontOrder $order): array => self::formatOrder($order))
            ->all();
    }

    /**
     * Find a single order by numeric ID.
     *
     * @return array<string, mixed>|null
     */
    public static function findOrder(int $orderId): ?array
    {
        self::ensureSeeded();

        $order = StorefrontOrder::with('items')->find($orderId);

        return $order ? self::formatOrder($order) : null;
    }

    /**
     * Persist a new order and line items into MySQL.
     *
     * @param  array<string, mixed>  $customerData
     * @param  array<int, array<string, mixed>>  $cartItems
     * @return array<string, mixed>
     */
    public static function addOrder(array $customerData, array $cartItems, ?int $userId = null): array
    {
        self::ensureSeeded();

        $total = 0.0;
        foreach ($cartItems as $entry) {
            $total += (float) $entry['line_total'];
        }

        $paymentTitle = match ($customerData['payment_method'] ?? 'cod') {
            'gcash' => 'GCash QR Payment',
            'bank_transfer' => 'Bank Transfer (BDO Unibank)',
            'cod' => 'Cash on delivery',
            default => (string) ($customerData['payment_method'] ?? 'Cash on delivery'),
        };

        $order = StorefrontOrder::create([
            'user_id' => $userId,
            'status' => 'processing',
            'currency' => 'PHP',
            'total_amount' => $total,
            'payment_method' => $customerData['payment_method'] ?? 'cod',
            'payment_method_title' => $paymentTitle,
            'billing_first_name' => $customerData['billing_first_name'],
            'billing_last_name' => $customerData['billing_last_name'],
            'billing_company' => $customerData['billing_company'] ?? null,
            'billing_address_1' => $customerData['billing_address_1'],
            'billing_address_2' => $customerData['billing_address_2'] ?? null,
            'billing_city' => $customerData['billing_city'],
            'billing_state' => $customerData['billing_state'] ?? 'Iloilo',
            'billing_postcode' => $customerData['billing_postcode'] ?? '5006',
            'billing_country' => $customerData['billing_country'] ?? 'PH',
            'billing_email' => $customerData['billing_email'],
            'billing_phone' => $customerData['billing_phone'] ?? null,
            'customer_note' => $customerData['order_comments'] ?? null,
            'placed_at' => now(),
        ]);

        foreach ($cartItems as $entry) {
            $order->items()->create([
                'product_id' => $entry['product_id'] ?? $entry['product']['id'],
                'variation_id' => $entry['variation_id'] ?? 0,
                'name' => $entry['display_name'] ?? $entry['product']['name'],
                'quantity' => $entry['quantity'],
                'unit_price' => $entry['unit_price'],
                'line_total' => $entry['line_total'],
            ]);
        }

        self::syncDispatchOrder($customerData, $cartItems, $total, $userId);

        return self::formatOrder($order->fresh('items'));
    }

    /**
     * Persist an aligned Member 3 Order & OrderItems record and decrement yard stock.
     *
     * @param  array<string, mixed>  $customerData
     * @param  array<int, array<string, mixed>>  $cartItems
     */
    private static function syncDispatchOrder(array $customerData, array $cartItems, float $total, ?int $userId): void
    {
        if (! Schema::hasTable('orders') || ! Schema::hasTable('order_items') || ! Schema::hasTable('products')) {
            return;
        }

        DB::transaction(function () use ($customerData, $cartItems, $total, $userId): void {
            $customerName = trim(($customerData['billing_first_name'] ?? '').' '.($customerData['billing_last_name'] ?? ''));
            $addressParts = array_filter([
                $customerData['billing_address_1'] ?? null,
                $customerData['billing_address_2'] ?? null,
                $customerData['billing_city'] ?? null,
                $customerData['billing_state'] ?? null,
                $customerData['billing_postcode'] ?? null,
            ]);

            $year = now()->format('Y');
            $prefix = "FPC-{$year}-";
            $nextSeq = ((int) Order::max('id')) + 1;
            $orderNumber = $prefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);
            while (Order::where('order_number', $orderNumber)->exists()) {
                $orderNumber = $prefix.Str::upper(Str::random(5));
            }

            $dispatchOrder = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'customer_name' => $customerName !== '' ? $customerName : 'Client',
                'customer_phone' => (string) ($customerData['billing_phone'] ?? ''),
                'delivery_address' => implode(', ', $addressParts),
                'payment_method' => (string) ($customerData['payment_method'] ?? 'cod'),
                'payment_proof_path' => $customerData['payment_proof_path'] ?? null,
                'subtotal' => $total,
                'delivery_fee' => 0.00,
                'total_amount' => $total,
                'status' => 'pending',
                'notes' => $customerData['order_comments'] ?? null,
            ]);

            foreach ($cartItems as $entry) {
                $slug = $entry['product']['slug'] ?? null;
                $sku = $entry['product']['sku'] ?? null;
                $product = Product::query()
                    ->when($slug, fn ($q) => $q->where('slug', $slug))
                    ->when($sku, fn ($q) => $q->orWhere('sku', $sku))
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    continue;
                }

                $qty = max(1, (int) ($entry['quantity'] ?? 1));

                OrderItem::create([
                    'order_id' => $dispatchOrder->id,
                    'product_id' => $product->id,
                    'product_name' => $entry['display_name'] ?? $product->name,
                    'unit' => $product->unit,
                    'quantity' => $qty,
                    'unit_price' => (float) $entry['unit_price'],
                    'line_total' => (float) $entry['line_total'],
                ]);

                if ($product->stock_qty >= $qty) {
                    $product->decrement('stock_qty', $qty);
                }
            }
        });
    }

    /**
     * Update an existing order's fulfillment status in MySQL.
     *
     * @return array<string, mixed>|null
     */
    public static function updateOrderStatus(int $orderId, string $status): ?array
    {
        self::ensureSeeded();

        $order = StorefrontOrder::with('items')->find($orderId);
        if (! $order) {
            return null;
        }

        $clean = str_replace('wc-', '', strtolower($status));
        $normalized = match ($clean) {
            'processing' => 'processing',
            'delivery', 'on-hold' => 'wc-delivery',
            'completed' => 'completed',
            'cancelled' => 'cancelled',
            default => 'pending',
        };

        self::pushUndoEntry('order', [
            'op' => 'update_order',
            'id' => $orderId,
            'before' => [
                'status' => $order->status,
            ],
        ]);

        $order->update(['status' => $normalized]);

        return self::formatOrder($order->fresh('items'));
    }

    /**
     * Delete an order and its line items from MySQL.
     */
    public static function deleteOrder(int $orderId): bool
    {
        self::ensureSeeded();

        $order = StorefrontOrder::with('items')->find($orderId);
        if (! $order) {
            return false;
        }

        self::pushUndoEntry('order', [
            'op' => 'delete_order',
            'order' => $order->getAttributes(),
            'items' => $order->items->map(fn (StorefrontOrderItem $it): array => $it->getAttributes())->all(),
        ]);

        $order->delete();

        return true;
    }

    /**
     * Push an admin action snapshot onto the session undo stack (max 20 per type).
     *
     * @param  array<string, mixed>  $entry
     */
    private static function pushUndoEntry(string $type, array $entry): int
    {
        $stack = session("gwapo_admin_undo.{$type}", []);
        if (! is_array($stack)) {
            $stack = [];
        }

        $stack[] = $entry;
        if (count($stack) > 20) {
            $stack = array_slice($stack, -20);
        }

        session(["gwapo_admin_undo.{$type}" => $stack]);

        return count($stack);
    }

    /**
     * Return available undo stack counts for each admin tab.
     *
     * @return array{product: int, order: int, inquiry: int}
     */
    public static function undoCounts(): array
    {
        return [
            'product' => count((array) session('gwapo_admin_undo.product', [])),
            'order' => count((array) session('gwapo_admin_undo.order', [])),
            'inquiry' => count((array) session('gwapo_admin_undo.inquiry', [])),
        ];
    }

    /**
     * Pop and revert the most recent admin action for the given section.
     *
     * @return array{message: string, undo_count: int, tab: string}|null
     */
    public static function undoLastAdminAction(string $type): ?array
    {
        $stack = session("gwapo_admin_undo.{$type}", []);
        if (! is_array($stack) || $stack === []) {
            return null;
        }

        $entry = array_pop($stack);
        session(["gwapo_admin_undo.{$type}" => $stack]);
        $remaining = count($stack);

        if ($type === 'product') {
            if (($entry['op'] ?? '') === 'update_product') {
                $product = StorefrontProduct::find((int) ($entry['id'] ?? 0));
                if ($product && is_array($entry['before'] ?? null)) {
                    $product->update($entry['before']);
                }

                return [
                    'message' => sprintf('Reverted last pricing/inventory edit for Material #%d.', (int) ($entry['id'] ?? 0)),
                    'undo_count' => $remaining,
                    'tab' => 'admin-inventory',
                ];
            }

            if (($entry['op'] ?? '') === 'delete_product' && is_array($entry['product'] ?? null)) {
                $attrs = $entry['product'];
                $baseSlug = (string) ($attrs['slug'] ?? 'construction-material');
                $slug = $baseSlug;
                $suffix = 2;
                while (StorefrontProduct::where('slug', $slug)->exists()) {
                    $slug = $baseSlug.'-'.$suffix;
                    $suffix++;
                }
                $attrs['slug'] = $slug;

                $product = new StorefrontProduct;
                $product->forceFill($attrs)->save();

                foreach ((array) ($entry['variations'] ?? []) as $varAttrs) {
                    if (is_array($varAttrs)) {
                        (new StorefrontProductVariation)->forceFill($varAttrs)->save();
                    }
                }

                return [
                    'message' => sprintf('Restored "%s" (#%d) to catalog.', (string) ($attrs['name'] ?? 'Material'), (int) $product->id),
                    'undo_count' => $remaining,
                    'tab' => 'admin-inventory',
                ];
            }
        }

        if ($type === 'order') {
            if (($entry['op'] ?? '') === 'update_order') {
                $order = StorefrontOrder::find((int) ($entry['id'] ?? 0));
                if ($order && is_array($entry['before'] ?? null)) {
                    $order->update($entry['before']);
                }

                return [
                    'message' => sprintf('Reverted fulfillment status for Order #%d.', (int) ($entry['id'] ?? 0)),
                    'undo_count' => $remaining,
                    'tab' => 'admin-orders',
                ];
            }

            if (($entry['op'] ?? '') === 'delete_order' && is_array($entry['order'] ?? null)) {
                $order = new StorefrontOrder;
                $order->forceFill($entry['order'])->save();

                foreach ((array) ($entry['items'] ?? []) as $itemAttrs) {
                    if (is_array($itemAttrs)) {
                        (new StorefrontOrderItem)->forceFill($itemAttrs)->save();
                    }
                }

                return [
                    'message' => sprintf('Restored Order #%d to dispatch records.', (int) $order->id),
                    'undo_count' => $remaining,
                    'tab' => 'admin-orders',
                ];
            }
        }

        if ($type === 'inquiry') {
            if (($entry['op'] ?? '') === 'update_inquiry') {
                $inquiry = ServiceInquiry::find((int) ($entry['id'] ?? 0));
                if ($inquiry && is_array($entry['before'] ?? null)) {
                    $inquiry->update($entry['before']);
                }

                return [
                    'message' => sprintf('Reverted status & feedback for Inquiry #INQ-%d.', (int) ($entry['id'] ?? 0)),
                    'undo_count' => $remaining,
                    'tab' => 'admin-quotes',
                ];
            }

            if (($entry['op'] ?? '') === 'delete_inquiry' && is_array($entry['inquiry'] ?? null)) {
                $inquiry = new ServiceInquiry;
                $inquiry->forceFill($entry['inquiry'])->save();

                return [
                    'message' => sprintf('Restored Inquiry #INQ-%d to quote records.', (int) $inquiry->id),
                    'undo_count' => $remaining,
                    'tab' => 'admin-quotes',
                ];
            }
        }

        return null;
    }
}
