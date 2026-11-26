<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    /**
     * Panay Island provinces covered by direct yard dispatch.
     *
     * @var array<int, string>
     */
    public const PANAY_PROVINCES = [
        'Iloilo',
        'Capiz',
        'Aklan',
        'Antique',
        'Guimaras',
    ];

    /**
     * Show the material dispatch checkout page.
     */
    public function index(): View|RedirectResponse
    {
        $summary = CartController::getCartSummary();

        if ($summary['items'] === []) {
            return redirect()->route('shop.index')
                ->with('error', 'Your dispatch cart is empty. Add materials before proceeding to checkout.');
        }

        return view('shop.checkout', [
            ...$summary,
            'provinces' => self::PANAY_PROVINCES,
        ]);
    }

    /**
     * Validate and persist a new material dispatch order within a DB transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $summary = CartController::getCartSummary();

        if ($summary['items'] === []) {
            return redirect()->route('shop.index')
                ->with('error', 'Your dispatch cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'delivery_province' => ['required', 'string', Rule::in(self::PANAY_PROVINCES)],
            'delivery_address' => ['required', 'string', 'min:10', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in(['cod', 'bank_transfer', 'gcash'])],
            'payment_proof' => [
                Rule::requiredIf(fn () => in_array($request->input('payment_method'), ['gcash', 'bank_transfer'], true)),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'delivery_province.in' => 'Direct yard dispatch is currently available across Panay Island & Guimaras only.',
            'payment_proof.required_if' => 'Please upload a screenshot or receipt of your GCash / Bank Transfer payment.',
        ]);

        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $fullAddress = trim($validated['delivery_address']) . ', ' . $validated['delivery_province'] . ', Panay Island';

        try {
            $order = DB::transaction(function () use ($summary, $validated, $fullAddress, $paymentProofPath): Order {
                $subtotal = 0.00;
                $lockedItems = [];

                foreach ($summary['items'] as $item) {
                    /** @var Product $product */
                    $product = Product::where('id', $item['product']->id)
                        ->where('is_active', true)
                        ->lockForUpdate()
                        ->first();

                    if (! $product || $product->stock_qty < $item['quantity']) {
                        $available = $product?->stock_qty ?? 0;
                        throw new RuntimeException("Insufficient stock for {$item['product']->name} (available: {$available}).");
                    }

                    $lineTotal = (float) $product->price * $item['quantity'];
                    $subtotal += $lineTotal;

                    $lockedItems[] = [
                        'product' => $product,
                        'quantity' => $item['quantity'],
                        'unit_price' => (float) $product->price,
                        'line_total' => $lineTotal,
                    ];
                }

                $deliveryFee = CartController::DELIVERY_FEE;
                $totalAmount = $subtotal + $deliveryFee;

                $order = Order::create([
                    'order_number' => $this->generateOrderNumber(),
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'delivery_address' => $fullAddress,
                    'payment_method' => $validated['payment_method'],
                    'payment_proof_path' => $paymentProofPath,
                    'subtotal' => $subtotal,
                    'delivery_fee' => $deliveryFee,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($lockedItems as $entry) {
                    /** @var Product $product */
                    $product = $entry['product'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit' => $product->unit,
                        'quantity' => $entry['quantity'],
                        'unit_price' => $entry['unit_price'],
                        'line_total' => $entry['line_total'],
                    ]);

                    $product->decrement('stock_qty', $entry['quantity']);
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        session()->forget('cart');
        session(['last_order_number' => $order->order_number]);

        return redirect()->route('checkout.confirmation', $order)
            ->with('success', "Order {$order->order_number} submitted for yard dispatch!");
    }

    /**
     * Display the order confirmation summary after checkout.
     */
    public function confirmation(Order $order): View
    {
        $isOwner = auth()->check() && $order->user_id === auth()->id();
        $isStaff = auth()->check() && auth()->user()->isStaff();
        $isRecentGuest = session('last_order_number') === $order->order_number;

        abort_unless($isOwner || $isStaff || $isRecentGuest, 403);

        $order->load('items');

        return view('shop.order-confirmation', compact('order'));
    }

    /**
     * Generate a unique order reference number (e.g. FPC-2026-0001).
     */
    private function generateOrderNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "FPC-{$year}-";

        $latest = Order::where('order_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('order_number');

        $nextSeq = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
            $nextSeq = ((int) $matches[1]) + 1;
        }

        $candidate = $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

        while (Order::where('order_number', $candidate)->exists()) {
            $candidate = $prefix . Str::upper(Str::random(5));
        }

        return $candidate;
    }
}
