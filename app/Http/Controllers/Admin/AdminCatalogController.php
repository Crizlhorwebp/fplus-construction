<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StorefrontOrderItem;
use App\Models\StorefrontProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCatalogController extends Controller
{
    /**
     * @var array<string, array{label: string, image: string}>
     */
    public const CATEGORIES = [
        'cement' => [
            'label' => 'CEMENT & BINDERS',
            'image' => 'uploads/2026/08/785200385_1581042726990281_5256494918180385780_n.jpg',
        ],
        'sand' => [
            'label' => 'AGGREGATES & RIVER SAND',
            'image' => 'uploads/2026/08/789561707_2990555297952245_4550339633702886744_n.jpg',
        ],
        'gravel' => [
            'label' => 'AGGREGATES & GRAVEL',
            'image' => 'uploads/2026/08/gravel.webp',
        ],
        'steel' => [
            'label' => 'STRUCTURAL STEEL & REBAR',
            'image' => 'uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png',
        ],
        'all' => [
            'label' => 'CONSTRUCTION SUPPLY',
            'image' => 'uploads/2026/08/deformed-steelbar-16mm-x-6m-grade-40.png',
        ],
    ];

    public function index(): View
    {
        return view('admin.catalog.index', [
            'products' => StorefrontProduct::orderBy('id')->paginate(15),
            'categories' => self::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', Rule::in(array_keys(self::CATEGORIES))],
            'sku' => ['nullable', 'string', 'max:60'],
            'regular_price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'sale_price' => ['nullable', 'numeric', 'min:0.01', 'lt:regular_price'],
            'in_stock' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'construction-material';
        $slug = $baseSlug;
        $suffix = 2;
        while (StorefrontProduct::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        $category = $validated['category'];
        $meta = self::CATEGORIES[$category];
        $regularPrice = (float) $validated['regular_price'];
        $salePrice = isset($validated['sale_price']) && $validated['sale_price'] !== ''
            ? (float) $validated['sale_price']
            : null;

        $product = StorefrontProduct::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'product_type' => 'simple',
            'category' => $category,
            'category_label' => $meta['label'],
            'sku' => ! empty($validated['sku']) ? strtoupper(trim($validated['sku'])) : strtoupper(Str::limit($baseSlug, 12, '')),
            'regular_price' => $regularPrice,
            'sale_price' => $salePrice,
            'price' => $salePrice ?? $regularPrice,
            'in_stock' => $request->boolean('in_stock', true),
            'is_steel' => $category === 'steel',
            'image' => $meta['image'],
            'short_description' => null,
            'description' => trim((string) ($validated['description'] ?? '')) ?: 'PNS and ASTM certified construction materials from F+ Construction Dumangas Yard.',
        ]);

        return redirect()
            ->route('admin.catalog.index')
            ->with('admin_success', sprintf('Catalog item "%s" (#%d) created.', $product->name, $product->id));
    }

    public function edit(StorefrontProduct $product): View
    {
        return view('admin.catalog.edit', [
            'product' => $product,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function update(Request $request, StorefrontProduct $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', Rule::in(array_keys(self::CATEGORIES))],
            'sku' => ['nullable', 'string', 'max:60'],
            'regular_price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'sale_price' => ['nullable', 'numeric', 'min:0.01', 'lt:regular_price'],
            'in_stock' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $category = $validated['category'];
        $meta = self::CATEGORIES[$category] ?? self::CATEGORIES['all'];
        $regularPrice = (float) $validated['regular_price'];
        $salePrice = isset($validated['sale_price']) && $validated['sale_price'] !== ''
            ? (float) $validated['sale_price']
            : null;

        $product->update([
            'name' => trim($validated['name']),
            'category' => $category,
            'category_label' => $meta['label'],
            'sku' => ! empty($validated['sku']) ? strtoupper(trim($validated['sku'])) : $product->sku,
            'regular_price' => $regularPrice,
            'sale_price' => $salePrice,
            'price' => $salePrice ?? $regularPrice,
            'in_stock' => $request->boolean('in_stock'),
            'is_steel' => $category === 'steel',
            'description' => trim((string) ($validated['description'] ?? '')) ?: $product->description,
        ]);

        return redirect()
            ->route('admin.catalog.index')
            ->with('admin_success', sprintf('Catalog item "%s" (#%d) updated.', $product->name, $product->id));
    }

    public function destroy(StorefrontProduct $product): RedirectResponse
    {
        if ($product->id === 96) {
            return redirect()
                ->route('admin.catalog.index')
                ->with('admin_error', 'Core service listing (#96) cannot be deleted.');
        }

        if (StorefrontOrderItem::where('product_id', $product->id)->exists()) {
            $product->update(['in_stock' => false]);

            return redirect()
                ->route('admin.catalog.index')
                ->with('admin_success', sprintf('"%s" has existing order history, so it was marked Out of Stock instead of deleted.', $product->name));
        }

        $name = $product->name;
        $product->variations()->delete();
        $product->delete();

        return redirect()
            ->route('admin.catalog.index')
            ->with('admin_success', sprintf('Catalog item "%s" removed.', $name));
    }
}
