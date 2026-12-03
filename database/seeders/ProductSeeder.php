<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed default F+ Construction yard dispatch materials.
     */
    public function run(): void
    {
        $bindersId = Category::where('slug', 'hydraulic-binders')->value('id');
        $fineId = Category::where('slug', 'fine-aggregates')->value('id');
        $coarseId = Category::where('slug', 'coarse-aggregates')->value('id');
        $steelId = Category::where('slug', 'masonry-and-steel')->value('id');

        $products = [
            [
                'category_id' => $bindersId,
                'sku' => 'ASTM-C150-01',
                'name' => 'Portland Cement (Type 1) — 40kg Bag',
                'slug' => 'portland-cement-type-1-40kg-bag',
                'unit' => 'Per 40kg Bag',
                'price' => 250.00,
                'stock_qty' => 850,
                'description' => 'ASTM C150 compliant high-strength general construction cement for structural slabs, beams, columns, and masonry.',
                'image_path' => 'assets/materials/portland-cement.png',
                'is_active' => true,
            ],
            [
                'category_id' => $fineId,
                'sku' => 'ASTM-C33-SAND',
                'name' => 'Washed River Sand',
                'slug' => 'washed-river-sand',
                'unit' => 'Per Ton / Cubic Yard',
                'price' => 1100.00,
                'stock_qty' => 140,
                'description' => 'Screened, silt-free fine aggregate washed for consistent concrete strength and smooth plastering finishes.',
                'image_path' => 'assets/materials/washed-river-sand.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $coarseId,
                'sku' => 'ASTM-C33-GRVL',
                'name' => 'Crushed Gravel 3/4"',
                'slug' => 'crushed-gravel-3-4',
                'unit' => 'Per Ton / Cubic Yard',
                'price' => 1320.00,
                'stock_qty' => 185,
                'description' => 'High-density quarry-crushed coarse aggregate graded for footings, structural slabs, columns, and roadworks.',
                'image_path' => 'assets/materials/crushed-gravel.jpg',
                'is_active' => true,
            ],
            [
                'category_id' => $steelId,
                'sku' => 'ASTM-A615-16MM',
                'name' => 'Deformed Steel Bar 16mm x 6m Grade 40',
                'slug' => 'deformed-steel-bar-16mm-x-6m-grade-40',
                'unit' => 'Per 6m Length',
                'price' => 365.00,
                'stock_qty' => 420,
                'description' => 'PNS 49 / ASTM A615 Grade 40 deformed reinforcing steel bar for columns, beams, footings, and structural slabs.',
                'image_path' => 'uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }
    }
}
