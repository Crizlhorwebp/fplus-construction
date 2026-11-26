<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public const DELIVERY_FEE = 500.00;

    /**
     * Display the current session-based material dispatch cart.
     */
    public function index(): View
    {
        $summary = self::getCartSummary();

        return view('cart.index', $summary);
    }

    /**
     * Add a material product to the session dispatch cart.
     */
    public function addToCart(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        $product = Product::where('is_active', true)->findOrFail($validated['product_id']);

        if ($product->stock_qty <= 0) {
            return back()->with('error', "{$product->name} is currently out of stock.");
        }

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$product->id]['quantity'] ?? 0);
        $newQty = $currentQty + (int) $validated['quantity'];

        if ($newQty > $product->stock_qty) {
            return back()->with('error', "Only {$product->stock_qty} units of {$product->name} are available in yard stock.");
        }

        $cart[$product->id] = [
            'product_id' => $product->id,
            'quantity' => $newQty,
        ];

        session(['cart' => $cart]);

        if ($request->boolean('redirect_to_cart')) {
            return redirect()->route('cart.index')
                ->with('success', "{$product->name} queued for dispatch.");
        }

        return back()->with('success', "Added {$validated['quantity']} x {$product->name} to your dispatch cart.");
    }

    /**
     * Update the quantity of a specific product in the dispatch cart.
     */
    public function updateQuantity(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:9999'],
        ]);

        if ($validated['quantity'] > $product->stock_qty) {
            return redirect()->route('cart.index')
                ->with('error', "Requested quantity exceeds available yard stock ({$product->stock_qty}) for {$product->name}.");
        }

        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = (int) $validated['quantity'];
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')
            ->with('success', "Updated quantity for {$product->name}.");
    }

    /**
     * Remove a product from the dispatch cart.
     */
    public function removeFromCart(Product $product): RedirectResponse
    {
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')
            ->with('success', "Removed {$product->name} from dispatch cart.");
    }

    /**
     * Clear all items from the dispatch cart.
     */
    public function clearCart(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Dispatch cart cleared.');
    }

    /**
     * Hydrate session cart entries with live product records and computed totals.
     *
     * @return array{items: array<int, array<string, mixed>>, subtotal: float, deliveryFee: float, totalAmount: float, itemCount: int}
     */
    public static function getCartSummary(): array
    {
        $sessionCart = session('cart', []);
        $productIds = array_keys($sessionCart);

        if ($productIds === []) {
            return [
                'items' => [],
                'subtotal' => 0.00,
                'deliveryFee' => 0.00,
                'totalAmount' => 0.00,
                'itemCount' => 0,
            ];
        }

        $products = Product::with('category')
            ->where('is_active', true)
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0.00;
        $itemCount = 0;

        foreach ($sessionCart as $productId => $entry) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }

            $quantity = max(1, (int) ($entry['quantity'] ?? 1));
            $lineTotal = (float) $product->price * $quantity;
            $subtotal += $lineTotal;
            $itemCount += $quantity;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'unit_price' => (float) $product->price,
                'line_total' => $lineTotal,
            ];
        }

        $deliveryFee = $items !== [] ? self::DELIVERY_FEE : 0.00;
        $totalAmount = $subtotal + $deliveryFee;

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'totalAmount' => $totalAmount,
            'itemCount' => $itemCount,
        ];
    }
}
