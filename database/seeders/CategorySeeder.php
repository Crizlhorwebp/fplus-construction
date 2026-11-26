<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed construction material categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hydraulic Binders',
                'slug' => 'hydraulic-binders',
                'description' => 'ASTM-compliant Portland and pozzolanic cement products for structural concrete and masonry works.',
            ],
            [
                'name' => 'Fine Aggregates',
                'slug' => 'fine-aggregates',
                'description' => 'Washed, screened, silt-free river sand for mortar, plastering, and concrete batching.',
            ],
            [
                'name' => 'Coarse Aggregates',
                'slug' => 'coarse-aggregates',
                'description' => 'Quarry-crushed gravel and graded stone aggregates for footings, columns, slabs, and roadworks.',
            ],
            [
                'name' => 'Masonry & Steel',
                'slug' => 'masonry-and-steel',
                'description' => 'Concrete hollow blocks, deformed reinforcing steel bars, and structural tie wire supplies.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
