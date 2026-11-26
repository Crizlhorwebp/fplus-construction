<?php

namespace Database\Seeders;

use App\Models\ServiceInquiry;
use App\Models\StorefrontOrder;
use App\Models\StorefrontProduct;
use App\Models\StorefrontProductVariation;
use Illuminate\Database\Seeder;

class GwapoStorefrontSeeder extends Seeder
{
    /**
     * Seed the exact storefront products, variations, orders, and inquiries
     * migrated from the live localhost/gwapo database.
     */
    public function run(): void
    {
        $products = [
            [
                'id' => 56,
                'name' => 'Portland Cement (Type 1) - 40kg Bag',
                'slug' => 'portland-cement-type-1-40kg-bag',
                'product_type' => 'simple',
                'category' => 'cement',
                'category_label' => 'CEMENT & BINDERS',
                'sku' => null,
                'regular_price' => 250.00,
                'sale_price' => null,
                'price' => 250.00,
                'in_stock' => true,
                'is_steel' => false,
                'image' => 'uploads/2026/08/785200385_1581042726990281_5256494918180385780_n.jpg',
                'short_description' => null,
                'description' => 'Premium-grade hydraulic cement ideal for general concrete construction, masonry, and structural plastering projects.',
            ],
            [
                'id' => 61,
                'name' => 'Washed River Sand (Per Ton / Yard)',
                'slug' => 'washed-river-sand-per-ton-yard',
                'product_type' => 'simple',
                'category' => 'sand',
                'category_label' => 'AGGREGATES & RIVER SAND',
                'sku' => null,
                'regular_price' => 1200.00,
                'sale_price' => 1100.00,
                'price' => 1100.00,
                'in_stock' => true,
                'is_steel' => false,
                'image' => 'uploads/2026/08/789561707_2990555297952245_4550339633702886744_n.jpg',
                'short_description' => null,
                'description' => 'Clean, screened fine aggregate suitable for concrete mix, plastering, and general masonry applications.',
            ],
            [
                'id' => 65,
                'name' => 'Crushed Gravel 3/4" (Per Ton / Yard)',
                'slug' => 'crushed-gravel-3-4-per-ton-yard',
                'product_type' => 'simple',
                'category' => 'gravel',
                'category_label' => 'AGGREGATES & GRAVEL',
                'sku' => null,
                'regular_price' => 1400.00,
                'sale_price' => 1320.00,
                'price' => 1320.00,
                'in_stock' => true,
                'is_steel' => false,
                'image' => 'uploads/2026/08/gravel.webp',
                'short_description' => null,
                'description' => 'High-strength angular crushed stone used as a core aggregate for structural concrete mixes, driveways, and foundations.',
            ],
            [
                'id' => 96,
                'name' => 'Construction & Development Services',
                'slug' => 'construction-development-services',
                'product_type' => 'variable',
                'category' => 'service',
                'category_label' => 'CONSTRUCTION SUPPLY',
                'sku' => 'RSDTL-CONST',
                'regular_price' => 255.00,
                'sale_price' => null,
                'price' => 9000.00,
                'in_stock' => true,
                'is_steel' => false,
                'image' => 'uploads/2026/09/WOWZ.jpg',
                'short_description' => 'Professional construction, renovation, architectural design, and project management services. Select your required service option from the dropdown to view details and proceed.',
                'description' => "<p data-path-to-node=\"2\">We offer comprehensive construction, design, and management solutions tailored to residential, commercial, and infrastructure projects. Choose from our specialized service tiers below:</p>\n\n<ul data-path-to-node=\"3\">\n<li>\n<p data-path-to-node=\"3,0,0\"><b data-path-to-node=\"3,0,0\" data-index-in-node=\"0\">Residential Construction:</b> Custom home building, townhouse developments, and single-family residential projects built to specification.</p>\n</li>\n<li>\n<p data-path-to-node=\"3,1,0\"><b data-path-to-node=\"3,1,0\" data-index-in-node=\"0\">Commercial Building:</b> Retail spaces, office buildings, warehouses, and commercial facility construction optimized for business operations.</p>\n</li>\n<li>\n<p data-path-to-node=\"3,2,0\"><b data-path-to-node=\"3,2,0\" data-index-in-node=\"0\">Renovation &amp; Remodeling:</b> Full structural renovations, interior upgrades, room additions, and facility modernizations.</p>\n</li>\n<li>\n<p data-path-to-node=\"3,3,0\"><b data-path-to-node=\"3,3,0\" data-index-in-node=\"0\">Architectural &amp; Civil Works:</b> Professional structural layout, site planning, civil engineering, foundation work, and spatial architecture design.</p>\n</li>\n<li>\n<p data-path-to-node=\"3,4,0\"><b data-path-to-node=\"3,4,0\" data-index-in-node=\"0\">Project Management:</b> End-to-end site oversight, budget management, material procurement, quality assurance, and timeline control.</p>\n</li>\n</ul>",
            ],
            [
                'id' => 112,
                'name' => 'Deformed Steel Bar 16mm x 6m Grade 40',
                'slug' => 'deformed-steel-bar-16mm-x-6m-grade-40',
                'product_type' => 'simple',
                'category' => 'steel',
                'category_label' => 'STRUCTURAL STEEL & REBAR',
                'sku' => null,
                'regular_price' => 485.00,
                'sale_price' => null,
                'price' => 485.00,
                'in_stock' => true,
                'is_steel' => true,
                'image' => 'uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png',
                'short_description' => null,
                'description' => 'ASTM PNS 49 compliant high-tensile rebar for structural columns and beams.',
            ],
        ];

        foreach ($products as $product) {
            StorefrontProduct::updateOrCreate(['id' => $product['id']], $product);
        }

        $variations = [
            [
                'id' => 97,
                'product_id' => 96,
                'attribute_name' => 'SERVICES',
                'attribute_value' => 'Residential Construction',
                'sku' => 'RSDTL-CONST',
                'regular_price' => 10000.00,
                'sale_price' => 9000.00,
                'price' => 9000.00,
                'in_stock' => true,
                'image' => 'uploads/2026/08/ni.jpg',
                'description' => "NOTICE: 10,000 PESOS PER SQUARE METER\n\nWe deliver end-to-end residential building services designed around safety, functionality, and aesthetic durability. From custom single-family homes and duplex layouts to multi-story housing and secure perimeter boundary walls, each project is planned with precise space utilization, engineered structural integrity, and tailored architectural detailing suited to modern living.",
            ],
            [
                'id' => 98,
                'product_id' => 96,
                'attribute_name' => 'SERVICES',
                'attribute_value' => 'Commercial Building',
                'sku' => 'COM-CONST',
                'regular_price' => 200000.00,
                'sale_price' => 150000.00,
                'price' => 150000.00,
                'in_stock' => true,
                'image' => 'uploads/2026/09/COMMERCIAL-BLDG.png',
                'description' => 'Our commercial division constructs high-capacity, code-compliant physical assets for businesses of all scales. Whether developing modern retail shops, functional multi-desk offices, distribution warehouses, or light industrial operations, we prioritize strict zoning compliance, heavy foot-traffic resilience, efficient utility routing, and fire-safety standards to ensure smooth day-to-day operations.',
            ],
            [
                'id' => 99,
                'product_id' => 96,
                'attribute_name' => 'SERVICES',
                'attribute_value' => 'Renovation & Remodeling',
                'sku' => 'REVO&REMOD-CONST',
                'regular_price' => 500000.00,
                'sale_price' => 450000.00,
                'price' => 450000.00,
                'in_stock' => true,
                'image' => 'uploads/2026/09/renovation.png',
                'description' => 'We revitalize existing structures to restore structural soundess, enhance energy efficiency, and modernize visual appeal. Our remodeling services cover targeted interior reconfigurations, full exterior facelifts, load-bearing structural repairs, room extensions, and roof system replacements—executed with minimal disruption to your routine and maximum structural protection.',
            ],
            [
                'id' => 100,
                'product_id' => 96,
                'attribute_name' => 'SERVICES',
                'attribute_value' => 'Architectural & Civil Works',
                'sku' => 'ARCHI&CIVIL_WORKS',
                'regular_price' => 50000.00,
                'sale_price' => 40000.00,
                'price' => 40000.00,
                'in_stock' => true,
                'image' => 'uploads/2026/09/789726632_1056060350513597_627178512214645436_n.png',
                'description' => 'This core division executes the vital skeletal and sub-surface elements required for long-term building stability. Services include deep foundation excavation, engineered earthworks, precise concrete batching and pouring, certified structural steel assembly, and durable masonry installations designed to resist seismic and environmental loads.',
            ],
            [
                'id' => 101,
                'product_id' => 96,
                'attribute_name' => 'SERVICES',
                'attribute_value' => 'Project Management',
                'sku' => null,
                'regular_price' => 50000.00,
                'sale_price' => 40000.00,
                'price' => 40000.00,
                'in_stock' => true,
                'image' => 'uploads/2026/09/PROJ_MANAGEMENT.png',
                'description' => 'We oversee projects from concept to final handover, eliminating cost overruns and construction delays. Our team provides itemized bill-of-quantities (BOQ) cost estimations, navigates municipal permits and clearance applications, manages vetted subcontractor crews, and maintains continuous, on-site quality and safety supervision throughout every build phase.',
            ],
        ];

        foreach ($variations as $variation) {
            StorefrontProductVariation::updateOrCreate(['id' => $variation['id']], $variation);
        }

        $orders = [
            [
                'id' => 79,
                'data' => [
                    'user_id' => null,
                    'status' => 'processing',
                    'currency' => 'PHP',
                    'total_amount' => 1320.00,
                    'payment_method' => 'cod',
                    'payment_method_title' => 'Cash on delivery',
                    'billing_first_name' => 'ROMER',
                    'billing_last_name' => 'ALDEP',
                    'billing_address_1' => 'hev abi',
                    'billing_city' => 'Ilong ilong',
                    'billing_state' => 'ILI',
                    'billing_postcode' => '6767',
                    'billing_country' => 'PH',
                    'billing_email' => 'poorkandbeans@gmail.com',
                    'placed_at' => '2026-09-02 15:23:38',
                ],
                'items' => [
                    [
                        'product_id' => 65,
                        'variation_id' => 0,
                        'name' => 'Crushed Gravel 3/4" (Per Ton / Yard)',
                        'quantity' => 1,
                        'unit_price' => 1320.00,
                        'line_total' => 1320.00,
                    ],
                ],
            ],
            [
                'id' => 104,
                'data' => [
                    'user_id' => null,
                    'status' => 'processing',
                    'currency' => 'PHP',
                    'total_amount' => 9250.00,
                    'payment_method' => 'cod',
                    'payment_method_title' => 'Cash on delivery',
                    'billing_first_name' => 'ROMER',
                    'billing_last_name' => 'ALDEP',
                    'billing_address_1' => 'hev abi',
                    'billing_city' => 'Ilong ilong',
                    'billing_state' => 'ILI',
                    'billing_postcode' => '6767',
                    'billing_country' => 'PH',
                    'billing_email' => 'poorkandbeans@gmail.com',
                    'placed_at' => '2026-09-02 16:58:16',
                ],
                'items' => [
                    [
                        'product_id' => 56,
                        'variation_id' => 0,
                        'name' => 'Portland Cement (Type 1) - 40kg Bag',
                        'quantity' => 1,
                        'unit_price' => 250.00,
                        'line_total' => 250.00,
                    ],
                    [
                        'product_id' => 96,
                        'variation_id' => 97,
                        'name' => 'Construction & Development Services - Residential Construction',
                        'quantity' => 1,
                        'unit_price' => 9000.00,
                        'line_total' => 9000.00,
                    ],
                ],
            ],
            [
                'id' => 109,
                'data' => [
                    'user_id' => null,
                    'status' => 'processing',
                    'currency' => 'PHP',
                    'total_amount' => 1850.00,
                    'payment_method' => 'cod',
                    'payment_method_title' => 'Cash on delivery',
                    'billing_first_name' => 'Johon',
                    'billing_last_name' => 'Messi',
                    'billing_address_1' => 'Kilid dalan',
                    'billing_address_2' => 'KILID DALAN ROAD',
                    'billing_city' => 'ILOILO CITY',
                    'billing_state' => 'ANT',
                    'billing_postcode' => '5000',
                    'billing_country' => 'PH',
                    'billing_email' => 'crizlhorfernando@gmail.com',
                    'placed_at' => '2026-10-26 19:37:14',
                ],
                'items' => [
                    [
                        'product_id' => 56,
                        'variation_id' => 0,
                        'name' => 'Portland Cement (Type 1) - 40kg Bag',
                        'quantity' => 3,
                        'unit_price' => 250.00,
                        'line_total' => 750.00,
                    ],
                    [
                        'product_id' => 61,
                        'variation_id' => 0,
                        'name' => 'Washed River Sand (Per Ton / Yard)',
                        'quantity' => 1,
                        'unit_price' => 1100.00,
                        'line_total' => 1100.00,
                    ],
                ],
            ],
        ];

        foreach ($orders as $entry) {
            if (! StorefrontOrder::whereKey($entry['id'])->exists()) {
                $order = StorefrontOrder::create(array_merge(['id' => $entry['id']], $entry['data']));
                foreach ($entry['items'] as $item) {
                    $order->items()->create($item);
                }
            }
        }

        $inquiries = [
            [
                'id' => 110,
                'client_name' => 'Engr. Roberto Delgado',
                'client_phone' => '0917 555 1234',
                'client_email' => 'roberto.delgado@iloilobuilders.ph',
                'project_scope' => 'Residential Construction',
                'project_notes' => 'Two-Storey Contemporary Residential Villa (320 sq.m floor area). Site located in Ermita, Dumangas, Iloilo. Requesting complete structural BOQ and architectural plan review.',
                'status' => 'In Estimation',
                'admin_notes' => 'Preliminary BOQ calculated at ₱5.2M. Structural blueprints scheduled for lead civil engineer sign-off this Friday.',
                'submitted_at' => '2026-10-27 04:00:00',
            ],
            [
                'id' => 111,
                'client_name' => 'Clarisse Montinola',
                'client_phone' => '0920 888 4321',
                'client_email' => 'cmontinola@agrocomplex.ph',
                'project_scope' => 'Commercial Building',
                'project_notes' => 'Pre-engineered steel warehouse and cold storage facility (1,500 sq.m). Heavy foundation slab, retaining wall, and drainage civil works required.',
                'status' => 'Approved / Scheduled',
                'admin_notes' => 'Ocular site inspection scheduled with Project Engineer for Thursday 9:00 AM.',
                'submitted_at' => '2026-10-27 04:00:00',
            ],
            [
                'id' => 114,
                'client_name' => 'Jed Dela Huevo',
                'client_phone' => '09610206228',
                'client_email' => 'crizlhorfernando@gmail.com',
                'project_scope' => 'Renovation & Remodeling (REVO&REMOD-CONST)',
                'project_notes' => 'DUmangas',
                'status' => 'Pending Review',
                'admin_notes' => '',
                'submitted_at' => '2026-10-28 22:00:00',
            ],
        ];

        foreach ($inquiries as $inq) {
            if (! ServiceInquiry::whereKey($inq['id'])->exists()) {
                ServiceInquiry::create($inq);
            }
        }
    }
}
