<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Display the active construction materials catalog with optional category filtering.
     */
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $activeCategory = $request->query('category');
        $search = trim((string) $request->query('search', ''));

        $productsQuery = Product::query()
            ->where('is_active', true)
            ->with('category')
            ->orderBy('id');

        if ($activeCategory) {
            $productsQuery->whereHas('category', function ($query) use ($activeCategory): void {
                $query->where('slug', $activeCategory);
            });
        }

        if ($search !== '') {
            $productsQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $productsQuery->get();

        return view('shop.index', compact('products', 'categories', 'activeCategory', 'search'));
    }
}
