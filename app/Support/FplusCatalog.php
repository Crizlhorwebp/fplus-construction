<?php

namespace App\Support;

use Illuminate\Support\Str;

class FplusCatalog
{
    /**
     * Default Final Checkpoint v2.4.0 products keyed by numeric ID.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function defaults(): array
    {
        return [
            56 => [
                'id' => 56,
                'name' => 'Portland Cement (Type 1) – 40kg Bag',
                'slug' => 'portland-cement-type-1-40kg-bag',
                'category' => 'cement',
                'category_label' => 'CEMENT & BINDERS',
                'sku' => 'ASTM-C150-01',
                'regular_price' => 250.00,
                'sale_price' => null,
                'price' => 250.00,
                'in_stock' => true,
                'is_service' => false,
                'is_steel' => false,
                'image' => 'uploads/2026/08/785200385_1581042726990281_5256494918180385780_n.jpg',
                'short_description' => 'ASTM C150 compliant high-strength Type 1 hydraulic cement for structural slabs, columns, beams, plastering, and masonry works.',
            ],
            61 => [
                'id' => 61,
                'name' => 'Washed River Sand (Per Ton / Yard)',
                'slug' => 'washed-river-sand-per-ton-yard',
                'category' => 'sand',
                'category_label' => 'AGGREGATES & RIVER SAND',
                'sku' => 'ASTM-C33-SAND',
                'regular_price' => 1200.00,
                'sale_price' => 1100.00,
                'price' => 1100.00,
                'in_stock' => true,
                'is_service' => false,
                'is_steel' => false,
                'image' => 'uploads/2026/08/789561707_2990555297952245_4550339633702886744_n.jpg',
                'short_description' => 'Double-screened, low-silt washed river sand ideal for high-strength concrete batching, mortar joints, and smooth architectural plastering.',
            ],
            65 => [
                'id' => 65,
                'name' => 'Crushed Gravel 3/4" (Per Ton / Yard)',
                'slug' => 'crushed-gravel-3-4-per-ton-yard',
                'category' => 'gravel',
                'category_label' => 'AGGREGATES & GRAVEL',
                'sku' => 'ASTM-C33-GRVL',
                'regular_price' => 1400.00,
                'sale_price' => 1320.00,
                'price' => 1320.00,
                'in_stock' => true,
                'is_service' => false,
                'is_steel' => false,
                'image' => 'uploads/2026/08/gravel.webp',
                'short_description' => 'Angular quarry-crushed 3/4" structural aggregate engineered for maximum mechanical interlock in heavy foundations, footings, and roadways.',
            ],
            112 => [
                'id' => 112,
                'name' => 'Deformed Steel Bar 16mm x 6m (Grade 40)',
                'slug' => 'deformed-steel-bar-16mm-x-6m-grade-40',
                'category' => 'steel',
                'category_label' => 'STRUCTURAL STEEL & REBAR',
                'sku' => 'PNS49-16MM',
                'regular_price' => 485.00,
                'sale_price' => null,
                'price' => 485.00,
                'in_stock' => true,
                'is_service' => false,
                'is_steel' => true,
                'image' => 'uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png',
                'short_description' => 'PNS 49 certified high-tensile hot-rolled ribbed rebar engineered for reinforced concrete columns, tie beams, and seismic foundations.',
            ],
            96 => [
                'id' => 96,
                'name' => 'Construction & Development Services',
                'slug' => 'construction-development-services',
                'category' => 'service',
                'category_label' => 'ENGINEERING & CONTRACTING',
                'sku' => 'RSDTL-CONST',
                'regular_price' => 9000.00,
                'sale_price' => null,
                'price' => 9000.00,
                'in_stock' => true,
                'is_service' => true,
                'is_steel' => false,
                'image' => 'uploads/2026/08/ni.jpg',
                'short_description' => 'Professional construction, renovation, architectural design, and project management services across Residential, Commercial, Civil, and Turnkey Supervision.',
                'tiers' => [
                    ['code' => 'RSDTL-CONST', 'name' => 'Residential Construction', 'price' => 9000.00, 'unit' => 'Per sq.m (Base Tier)'],
                    ['code' => 'ARCHI&CIVIL_WORKS', 'name' => 'Architectural & Civil Works', 'price' => 40000.00, 'unit' => 'Blueprint & Grading Tier'],
                    ['code' => 'PROJ-MANAGEMENT', 'name' => 'Project Management & QA/QC', 'price' => 40000.00, 'unit' => 'Milestone Retainer'],
                    ['code' => 'COM-CONST', 'name' => 'Commercial Building', 'price' => 150000.00, 'unit' => 'Mobilization Tier'],
                    ['code' => 'REVO&REMOD-CONST', 'name' => 'Renovation & Remodeling', 'price' => 450000.00, 'unit' => 'Retrofit Package'],
                ],
            ],
        ];
    }

    /**
     * Return all products merged with any session admin edits/additions.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function allProducts(): array
    {
        $products = self::defaults();
        $custom = session('gwapo_custom_products', []);
        $overrides = session('gwapo_product_overrides', []);

        foreach ($custom as $id => $item) {
            $products[(int) $id] = $item;
        }

        foreach ($overrides as $id => $patch) {
            $intId = (int) $id;
            if (isset($products[$intId])) {
                $products[$intId] = array_merge($products[$intId], $patch);
            }
        }

        return $products;
    }

    /**
     * Return material products only (excluding construction services).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function materials(): array
    {
        return array_values(array_filter(
            self::allProducts(),
            fn (array $item): bool => empty($item['is_service'])
        ));
    }

    /**
     * Find a single product or service by URL slug.
     *
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        foreach (self::allProducts() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    /**
     * Find a single product or service by numeric ID.
     *
     * @return array<string, mixed>|null
     */
    public static function findById(int $id): ?array
    {
        return self::allProducts()[$id] ?? null;
    }

    /**
     * Update an existing product's pricing and stock status in session.
     *
     * @return array<string, mixed>|null
     */
    public static function updateProduct(int $id, string $regularPrice, string $salePrice, string $stockStatus): ?array
    {
        $product = self::findById($id);
        if (! $product) {
            return null;
        }

        $reg = is_numeric($regularPrice) ? (float) $regularPrice : (float) $product['regular_price'];
        $sale = ($salePrice !== '' && is_numeric($salePrice)) ? (float) $salePrice : null;

        $overrides = session('gwapo_product_overrides', []);
        $overrides[$id] = [
            'regular_price' => $reg,
            'sale_price' => $sale,
            'price' => $sale !== null ? $sale : $reg,
            'in_stock' => $stockStatus === 'instock',
        ];
        session(['gwapo_product_overrides' => $overrides]);

        return self::findById($id);
    }

    /**
     * Add a new material product to the session catalog.
     *
     * @return array<string, mixed>
     */
    public static function addProduct(string $title, float $price, string $stockStatus, string $description): array
    {
        $all = self::allProducts();
        $nextId = max(array_keys($all)) + 1;
        $slug = Str::slug($title).'-'.$nextId;

        $item = [
            'id' => $nextId,
            'name' => $title,
            'slug' => $slug,
            'category' => 'steel',
            'category_label' => 'CONSTRUCTION SUPPLY',
            'sku' => 'FPC-'.$nextId,
            'regular_price' => $price,
            'sale_price' => null,
            'price' => $price,
            'in_stock' => $stockStatus === 'instock',
            'is_service' => false,
            'is_steel' => false,
            'image' => 'uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png',
            'short_description' => $description !== '' ? $description : 'PNS and ASTM certified construction materials for Iloilo projects.',
        ];

        $custom = session('gwapo_custom_products', []);
        $custom[$nextId] = $item;
        session(['gwapo_custom_products' => $custom]);

        return $item;
    }

    /**
     * Get raw cart quantities keyed by cart item key.
     *
     * @return array<string, array{key: string, product_id: int, quantity: int}>
     */
    public static function rawCart(): array
    {
        return session('gwapo_cart', []);
    }

    /**
     * Get enriched cart line items with totals.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function cartItems(): array
    {
        $items = [];

        foreach (self::rawCart() as $key => $entry) {
            $product = self::findById((int) ($entry['product_id'] ?? 0));
            if (! $product) {
                continue;
            }

            $qty = max(1, (int) ($entry['quantity'] ?? 1));
            $unitPrice = (float) $product['price'];

            $items[] = [
                'key' => $key,
                'product' => $product,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * $qty,
            ];
        }

        return $items;
    }

    public static function cartCount(): int
    {
        $count = 0;

        foreach (self::rawCart() as $entry) {
            $count += max(0, (int) ($entry['quantity'] ?? 0));
        }

        return $count;
    }

    public static function cartTotal(): float
    {
        $total = 0.0;

        foreach (self::cartItems() as $item) {
            $total += (float) $item['line_total'];
        }

        return $total;
    }

    public static function addToCart(int $productId, int $quantity = 1): ?string
    {
        $product = self::findById($productId);
        if (! $product || ! $product['in_stock']) {
            return null;
        }

        $cart = self::rawCart();
        $key = 'item_'.$productId;
        $qty = max(1, $quantity);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $qty;
        } else {
            $cart[$key] = [
                'key' => $key,
                'product_id' => $productId,
                'quantity' => $qty,
            ];
        }

        session(['gwapo_cart' => $cart]);

        return $key;
    }

    public static function removeFromCart(string $cartItemKey = '', int $productId = 0): bool
    {
        $cart = self::rawCart();
        $removed = false;

        if ($cartItemKey !== '' && isset($cart[$cartItemKey])) {
            unset($cart[$cartItemKey]);
            $removed = true;
        } elseif ($productId > 0) {
            foreach ($cart as $k => $entry) {
                if ((int) ($entry['product_id'] ?? 0) === $productId) {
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
     * Update quantities in the cart; removes items set to <= 0.
     *
     * @param  array<string, mixed>  $quantities
     */
    public static function updateCartQuantities(array $quantities): void
    {
        $cart = self::rawCart();

        foreach ($quantities as $key => $rawQty) {
            $cleanKey = (string) $key;
            if (! isset($cart[$cleanKey])) {
                continue;
            }

            $qty = (int) $rawQty;
            if ($qty <= 0) {
                unset($cart[$cleanKey]);
            } else {
                $cart[$cleanKey]['quantity'] = $qty;
            }
        }

        session(['gwapo_cart' => $cart]);
    }

    public static function clearCart(): void
    {
        session()->forget('gwapo_cart');
    }

    /**
     * Return inquiries stored in session, seeded with authentic sample dossiers.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function inquiries(): array
    {
        if (! session()->has('gwapo_inquiries')) {
            session(['gwapo_inquiries' => [
                101 => [
                    'id' => 101,
                    'client_name' => 'Engr. Roberto Delgado',
                    'client_phone' => '0917 555 1234',
                    'client_email' => 'client@fplus.ph',
                    'project_scope' => 'Residential Construction (RSDTL-CONST)',
                    'project_notes' => 'Two-Storey Contemporary Residential Villa (320 sq.m floor area). Site located in Ermita, Dumangas, Iloilo. Requesting complete structural BOQ and architectural plan review.',
                    'status' => 'In Estimation',
                    'admin_notes' => 'Preliminary BOQ calculated at ₱5.2M. Structural blueprints scheduled for lead civil engineer sign-off this Friday.',
                    'date' => 'Oct 25, 2026 · 10:15 AM',
                ],
                102 => [
                    'id' => 102,
                    'client_name' => 'Clarisse Montinola',
                    'client_phone' => '0920 888 4321',
                    'client_email' => 'cmontinola@agrocomplex.ph',
                    'project_scope' => 'Commercial Building (COM-CONST)',
                    'project_notes' => 'Pre-engineered steel warehouse and cold storage facility (1,500 sq.m). Heavy foundation slab, retaining wall, and drainage civil works required.',
                    'status' => 'Pending Review',
                    'admin_notes' => '',
                    'date' => 'Oct 28, 2026 · 02:40 PM',
                ],
            ]]);
        }

        return array_values(session('gwapo_inquiries', []));
    }

    /**
     * Record a new inquiry into session storage.
     *
     * @param  array<string, string>  $data
     * @return array<string, mixed>
     */
    public static function addInquiry(array $data): array
    {
        self::inquiries();
        $existing = session('gwapo_inquiries', []);
        $nextId = empty($existing) ? 101 : (max(array_keys($existing)) + 1);

        $record = [
            'id' => $nextId,
            'client_name' => $data['client_name'],
            'client_phone' => $data['client_phone'],
            'client_email' => $data['client_email'],
            'project_scope' => $data['project_scope'],
            'project_notes' => $data['project_notes'],
            'status' => 'Pending Review',
            'admin_notes' => '',
            'date' => now()->format('M j, Y · g:i A'),
        ];

        $existing = [$nextId => $record] + $existing;
        session(['gwapo_inquiries' => $existing]);

        return $record;
    }

    public static function updateInquiry(int $inquiryId, string $status, string $adminNotes): bool
    {
        self::inquiries();
        $existing = session('gwapo_inquiries', []);

        if (! isset($existing[$inquiryId])) {
            return false;
        }

        $existing[$inquiryId]['status'] = $status;
        $existing[$inquiryId]['admin_notes'] = $adminNotes;
        session(['gwapo_inquiries' => $existing]);

        return true;
    }

    /**
     * Return material orders stored in session, seeded with sample Iloilo hauls.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function orders(): array
    {
        if (! session()->has('gwapo_orders')) {
            session(['gwapo_orders' => [
                1001 => [
                    'id' => 1001,
                    'date' => 'Oct 26, 2026 · 08:30 AM',
                    'status' => 'wc-delivery',
                    'status_label' => 'Out for Delivery',
                    'total' => 11900.00,
                    'total_formatted' => '₱11,900.00',
                    'customer_name' => 'Juan Dela Cruz',
                    'customer_email' => 'client@fplus.ph',
                    'customer_phone' => '+63 908 782 7867',
                    'shipping_address' => 'Brgy. Ermita, Dumangas, Iloilo 5006',
                    'payment_method' => 'Cash on Delivery (Dump Truck Yard Dispatch)',
                    'items' => [
                        ['name' => 'Portland Cement (Type 1) – 40kg Bag', 'qty' => 20, 'price' => '₱250.00', 'total' => '₱5,000.00'],
                        ['name' => 'Washed River Sand (Per Ton / Yard)', 'qty' => 2, 'price' => '₱1,100.00', 'total' => '₱2,200.00'],
                        ['name' => 'Crushed Gravel 3/4" (Per Ton / Yard)', 'qty' => 2, 'price' => '₱1,320.00', 'total' => '₱2,640.00'],
                        ['name' => 'Deformed Steel Bar 16mm x 6m (Grade 40)', 'qty' => 4, 'price' => '₱485.00', 'total' => '₱1,940.00'],
                    ],
                ],
            ]]);
        }

        return array_values(session('gwapo_orders', []));
    }

    /**
     * Record a new order in session storage.
     *
     * @param  array<string, mixed>  $customerData
     * @param  array<int, array<string, mixed>>  $cartItems
     * @return array<string, mixed>
     */
    public static function addOrder(array $customerData, array $cartItems): array
    {
        self::orders();
        $existing = session('gwapo_orders', []);
        $nextId = empty($existing) ? 1001 : (max(array_keys($existing)) + 1);

        $total = 0.0;
        $lineItems = [];
        foreach ($cartItems as $entry) {
            $lineTotal = (float) $entry['line_total'];
            $total += $lineTotal;
            $lineItems[] = [
                'name' => $entry['product']['name'],
                'qty' => $entry['quantity'],
                'price' => '₱'.number_format((float) $entry['unit_price'], 2),
                'total' => '₱'.number_format($lineTotal, 2),
            ];
        }

        $record = [
            'id' => $nextId,
            'date' => now()->format('M j, Y · g:i A'),
            'status' => 'pending',
            'status_label' => 'Pending Verification',
            'total' => $total,
            'total_formatted' => '₱'.number_format($total, 2),
            'customer_name' => $customerData['customer_name'],
            'customer_email' => $customerData['customer_email'],
            'customer_phone' => $customerData['customer_phone'],
            'shipping_address' => trim($customerData['delivery_address'].', '.$customerData['city'].', Iloilo'),
            'payment_method' => $customerData['payment_method'],
            'items' => $lineItems,
        ];

        $existing = [$nextId => $record] + $existing;
        session(['gwapo_orders' => $existing]);

        return $record;
    }

    public static function updateOrderStatus(int $orderId, string $status): ?array
    {
        self::orders();
        $existing = session('gwapo_orders', []);

        if (! isset($existing[$orderId])) {
            return null;
        }

        $label = match ($status) {
            'processing' => 'Processing & Batching',
            'wc-delivery', 'delivery', 'on-hold' => 'Out for Delivery',
            'completed' => 'Completed / Delivered',
            'cancelled' => 'Cancelled',
            default => 'Pending Verification',
        };

        $existing[$orderId]['status'] = $status;
        $existing[$orderId]['status_label'] = $label;
        session(['gwapo_orders' => $existing]);

        return $existing[$orderId];
    }
}
