<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\Role;
use App\Models\ServiceInquiry;
use App\Models\StorefrontOrder;
use App\Models\User;
use App\Support\FplusCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(Request $request): View|RedirectResponse
    {
        if ($request->filled('add-to-cart')) {
            FplusCatalog::addToCart(
                (int) $request->query('add-to-cart'),
                max(1, (int) $request->query('quantity', 1)),
                (int) $request->query('variation_id', 0)
            );

            return redirect()->route('home');
        }

        return view('welcome');
    }

    public function services(): View
    {
        return view('services.index');
    }

    public function shop(Request $request): View|RedirectResponse
    {
        if ($request->filled('add-to-cart')) {
            FplusCatalog::addToCart(
                (int) $request->query('add-to-cart'),
                max(1, (int) $request->query('quantity', 1)),
                (int) $request->query('variation_id', 0)
            );

            return redirect()->route('shop.index');
        }

        $search = trim((string) $request->query('search', ''));
        $products = FplusCatalog::materials();

        $stockBySlug = [];
        if (Schema::hasTable('products')) {
            $stockBySlug = Product::pluck('stock_qty', 'slug')->all();
        }

        $products = array_values(array_filter(array_map(function (array $item) use ($stockBySlug): array {
            $item['stock_qty'] = $stockBySlug[$item['slug']] ?? null;

            return $item;
        }, $products), function (array $item) use ($search): bool {
            if ($search === '') {
                return true;
            }

            $haystack = strtolower($item['name'].' '.$item['sku'].' '.$item['category_label'].' '.($item['short_description'] ?? ''));

            return str_contains($haystack, strtolower($search));
        }));

        return view('shop.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function product(Request $request, string $slug): View|RedirectResponse
    {
        $product = FplusCatalog::findBySlug($slug);
        abort_if($product === null, 404);

        if ($request->filled('add-to-cart')) {
            $qty = max(1, (int) $request->query('quantity', 1));
            $variationId = (int) $request->query('variation_id', 0);
            $attrs = [];
            if ($request->filled('attribute_services')) {
                $attrs['attribute_services'] = (string) $request->query('attribute_services');
            }

            FplusCatalog::addToCart((int) $request->query('add-to-cart'), $qty, $variationId, $attrs);

            return redirect()->route('products.show', $slug)->with('cart_notice', sprintf('"%s" has been added to your cart.', $product['name']));
        }

        $related = array_values(array_filter(
            FplusCatalog::materials(),
            fn (array $item): bool => $item['id'] !== $product['id']
        ));

        return view('shop.show', [
            'product' => $product,
            'relatedProducts' => array_slice($related, 0, 4),
        ]);
    }

    public function cart(Request $request): View|RedirectResponse
    {
        if ($request->filled('add-to-cart')) {
            $qty = max(1, (int) $request->query('quantity', 1));
            FplusCatalog::addToCart(
                (int) $request->query('add-to-cart'),
                $qty,
                (int) $request->query('variation_id', 0)
            );

            return redirect()->route('cart.index');
        }

        if ($request->boolean('clear_cart')) {
            FplusCatalog::clearCart();

            return redirect()->route('cart.index');
        }

        if ($request->filled('update_cart') && is_array($request->query('cart'))) {
            $quantities = [];
            foreach ($request->query('cart') as $key => $row) {
                if (is_array($row) && isset($row['qty'])) {
                    $quantities[(string) $key] = (int) $row['qty'];
                }
            }
            FplusCatalog::updateCartQuantities($quantities);

            return redirect()->route('cart.index');
        }

        if ($request->filled('remove_item')) {
            FplusCatalog::removeFromCart((string) $request->query('remove_item'));

            return redirect()->route('cart.index');
        }

        return view('cart.index', [
            'cartItems' => FplusCatalog::cartItems(),
            'cartTotal' => FplusCatalog::cartTotal(),
        ]);
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        if ($request->filled('add-to-cart')) {
            $qty = max(1, (int) $request->query('quantity', 1));
            FplusCatalog::addToCart(
                (int) $request->query('add-to-cart'),
                $qty,
                (int) $request->query('variation_id', 0)
            );

            return redirect()->route('checkout.index');
        }

        $orderId = (int) $request->query('order', 0);
        $confirmedOrder = $orderId > 0 ? FplusCatalog::findOrder($orderId) : null;

        return view('checkout.index', [
            'cartItems' => FplusCatalog::cartItems(),
            'cartTotal' => FplusCatalog::cartTotal(),
            'confirmedOrder' => $confirmedOrder,
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $cartItems = FplusCatalog::cartItems();
        if (empty($cartItems)) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Please add at least one construction material before placing an order.']);
        }

        // Normalize WooCommerce billing_* fields or simplified customer_* payload into billing_* fields
        $merged = $request->all();
        if (empty($merged['billing_first_name']) && ! empty($merged['customer_name'])) {
            $parts = preg_split('/\s+/', trim((string) $merged['customer_name']), 2);
            $merged['billing_first_name'] = $parts[0] ?? 'Client';
            $merged['billing_last_name'] = $parts[1] ?? '';
        }
        $merged['billing_email'] ??= $merged['customer_email'] ?? null;
        $merged['billing_phone'] ??= $merged['customer_phone'] ?? null;
        $merged['billing_address_1'] ??= $merged['delivery_address'] ?? null;
        $merged['billing_city'] ??= $merged['city'] ?? null;
        $merged['billing_state'] ??= 'Iloilo';
        $merged['billing_postcode'] ??= '5006';
        $merged['billing_country'] ??= 'PH';
        $merged['payment_method'] ??= 'cod';

        $validated = Validator::make($merged, [
            'billing_first_name' => ['required', 'string', 'max:100'],
            'billing_last_name' => ['nullable', 'string', 'max:100'],
            'billing_company' => ['nullable', 'string', 'max:150'],
            'billing_country' => ['required', 'string', 'max:10'],
            'billing_address_1' => ['required', 'string', 'max:255'],
            'billing_address_2' => ['nullable', 'string', 'max:255'],
            'billing_city' => ['required', 'string', 'max:100'],
            'billing_state' => ['required', 'string', 'max:100'],
            'billing_postcode' => ['required', 'string', 'max:20'],
            'billing_phone' => ['required', 'string', 'max:40'],
            'billing_email' => ['required', 'email', 'max:255'],
            'order_comments' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', 'string', Rule::in(['cod', 'gcash', 'bank_transfer'])],
            'payment_proof' => [
                Rule::requiredIf(fn () => in_array($merged['payment_method'] ?? 'cod', ['gcash', 'bank_transfer'], true)),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ], [
            'payment_proof.required_if' => 'Please upload a screenshot or receipt of your GCash / Bank Transfer payment.',
        ])->validate();

        $validated['billing_last_name'] ??= '';
        if ($request->hasFile('payment_proof')) {
            $validated['payment_proof_path'] = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $order = FplusCatalog::addOrder($validated, $cartItems, $request->user()?->id);
        FplusCatalog::clearCart();

        return redirect()->route('checkout.index', ['order' => $order['id']]);
    }

    public function portal(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user !== null && $user->isAdmin();
        $adminView = $isAdmin && $request->query('view') !== 'client';

        $userOrders = FplusCatalog::ordersForUser($user);
        $userInquiries = FplusCatalog::inquiriesForUser($user);

        $firstName = $user?->first_name ?: ($user ? (explode(' ', trim($user->name))[0] ?: $user->name) : '');
        $lastName = $user?->last_name ?: ($user ? trim(substr($user->name, strlen($firstName))) : '');

        return view('portal.index', [
            'user' => $user,
            'firstName' => $firstName,
            'lastName' => $lastName,
            'isAdmin' => $isAdmin,
            'adminView' => $adminView,
            'adminProducts' => array_values(FplusCatalog::allProducts('title')),
            'adminOrders' => FplusCatalog::orders(),
            'adminInquiries' => FplusCatalog::inquiries(),
            'undoCounts' => FplusCatalog::undoCounts(),
            'userOrders' => $userOrders,
            'userInquiries' => $userInquiries,
            'billingPhone' => $user?->phone ?? '',
            'billingAddress1' => $user?->billing_address_1 ?: ($user?->address ?? ''),
            'billingCity' => $user?->billing_city ?: 'Dumangas',
            'billingState' => $user?->billing_state ?: 'Iloilo',
            'billingPostcode' => $user?->billing_postcode ?: '5006',
        ]);
    }

    public function portalLogout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal');
    }

    public function ajax(Request $request): JsonResponse
    {
        $action = (string) $request->input('action', '');

        return match ($action) {
            'gwapo_cart_action' => $this->handleCartAjax($request),
            'gwapo_submit_inquiry' => $this->handleInquiryAjax($request),
            'gwapo_portal_login' => $this->handlePortalLogin($request),
            'gwapo_portal_register' => $this->handlePortalRegister($request),
            'gwapo_portal_reset_password' => $this->handlePortalResetPassword($request),
            'gwapo_portal_update_profile' => $this->handlePortalUpdateProfile($request),
            'gwapo_portal_update_product' => $this->handleAdminUpdateProduct($request),
            'gwapo_portal_add_product' => $this->handleAdminAddProduct($request),
            'gwapo_portal_delete_product' => $this->handleAdminDeleteProduct($request),
            'gwapo_portal_update_order_status' => $this->handleAdminUpdateOrderStatus($request),
            'gwapo_portal_delete_order' => $this->handleAdminDeleteOrder($request),
            'gwapo_portal_update_inquiry' => $this->handleAdminUpdateInquiry($request),
            'gwapo_portal_delete_inquiry' => $this->handleAdminDeleteInquiry($request),
            'gwapo_portal_undo_action' => $this->handleAdminUndoAction($request),
            default => response()->json(['success' => false, 'data' => ['message' => 'Unknown action.']], 400),
        };
    }

    private function handleCartAjax(Request $request): JsonResponse
    {
        $subAction = (string) $request->input('sub_action', '');

        if ($subAction === 'add_item') {
            $productId = (int) $request->input('product_id', 0);
            $quantity = max(1, (int) $request->input('quantity', 1));
            $variationId = (int) $request->input('variation_id', 0);
            $variationAttrs = $request->input('variation', []);
            if (! is_array($variationAttrs)) {
                $variationAttrs = [];
            }

            $key = FplusCatalog::addToCart($productId, $quantity, $variationId, $variationAttrs);

            if ($key === null) {
                return response()->json([
                    'success' => false,
                    'data' => ['message' => 'Selected material is unavailable or out of stock.'],
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'cart_item_key' => $key,
                    'cart_count' => FplusCatalog::cartCount(),
                    'cart_hash' => md5((string) FplusCatalog::cartCount()),
                ],
            ]);
        }

        if ($subAction === 'remove_item') {
            $removed = FplusCatalog::removeFromCart(
                (string) $request->input('cart_item_key', ''),
                (int) $request->input('product_id', 0)
            );

            $cartHtml = view('cart.partials.table', [
                'cartItems' => FplusCatalog::cartItems(),
                'cartTotal' => FplusCatalog::cartTotal(),
            ])->render();

            return response()->json([
                'success' => true,
                'data' => [
                    'removed' => $removed,
                    'cart_count' => FplusCatalog::cartCount(),
                    'is_empty' => FplusCatalog::cartCount() === 0,
                    'cart_html' => $cartHtml,
                ],
            ]);
        }

        if ($subAction === 'update_quantities') {
            $quantities = $request->input('quantities', []);
            if (is_array($quantities)) {
                FplusCatalog::updateCartQuantities($quantities);
            }

            $cartHtml = view('cart.partials.table', [
                'cartItems' => FplusCatalog::cartItems(),
                'cartTotal' => FplusCatalog::cartTotal(),
            ])->render();

            return response()->json([
                'success' => true,
                'data' => [
                    'updated' => true,
                    'cart_count' => FplusCatalog::cartCount(),
                    'is_empty' => FplusCatalog::cartCount() === 0,
                    'cart_html' => $cartHtml,
                ],
            ]);
        }

        return response()->json([
            'success' => false,
            'data' => ['message' => 'Unknown cart operation.'],
        ]);
    }

    private function handleInquiryAjax(Request $request): JsonResponse
    {
        if ($request->user() && $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Online Requisition & Appointment is restricted to client/customer accounts.'],
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'client_name' => ['required', 'string', 'max:150'],
            'client_phone' => ['required', 'string', 'max:30'],
            'client_email' => ['required', 'email', 'max:255'],
            'project_scope' => ['required', 'string', 'max:150'],
            'site_location' => ['nullable', 'string', 'max:255'],
            'floor_area_sqm' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'project_notes' => ['required', 'string', 'max:3000'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => $validator->errors()->first()],
            ], 422);
        }

        $validated = $validator->validated();
        $record = FplusCatalog::addInquiry($validated, $request->user()?->id);
        session(['last_inquiry_id' => $record['id']]);

        $to = 'jcjamesula@gmail.com';
        $subject = sprintf('Service Inquiry: %s', $validated['project_scope']);
        $body = "A new construction inquiry / project dispatch has been submitted on F+ Construction:\n\n"
            ."Client Name / Company : {$validated['client_name']}\n"
            ."Contact Phone Number  : {$validated['client_phone']}\n"
            ."Email Address         : {$validated['client_email']}\n"
            ."Service Division      : {$validated['project_scope']}\n\n"
            ."PROJECT LOCATION & SCOPE DETAILS:\n{$validated['project_notes']}\n";

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Dispatch logged! Your request was routed directly to jcjamesula@gmail.com and recorded in your Client Dossier.',
                'subject' => $subject,
                'inquiry_id' => $record['id'],
                'proposal_url' => route('services.workflow.proposal', $record['id']),
                'mailto_body' => $body,
                'mailto_url' => 'mailto:'.rawurlencode($to).'?subject='.rawurlencode($subject).'&body='.rawurlencode($body),
            ],
        ]);
    }

    private function handlePortalLogin(Request $request): JsonResponse
    {
        $login = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');
        $remember = $request->input('remember') === 'forever';

        if ($login === '' || $password === '') {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Please provide both username/email and password.'],
            ]);
        }

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        if (! Auth::attempt([$field => $login, 'password' => $password, 'is_active' => true], $remember)) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Invalid credentials or account deactivated.'],
            ]);
        }

        $request->session()->regenerate();
        $user = $request->user();
        $isAdmin = $user !== null && $user->isAdmin();

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Authentication verified. Welcome back!',
                'redirect' => $isAdmin ? route('portal', ['portal' => 'admin']) : route('portal'),
                'is_admin' => $isAdmin,
            ],
        ]);
    }

    private function handlePortalRegister(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => $validator->errors()->first()],
            ]);
        }

        $data = $validator->validated();
        $clientRoleId = Role::where('slug', UserRole::CLIENT->value)->value('id');

        $user = User::create([
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company_name' => $data['last_name'],
            'billing_city' => 'Dumangas',
            'billing_state' => 'Iloilo',
            'billing_postcode' => '5006',
            'role' => UserRole::CLIENT,
            'role_id' => $clientRoleId,
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => Hash::make($data['password']),
        ]);

        ServiceInquiry::whereRaw('LOWER(client_email) = ?', [strtolower($user->email)])
            ->whereNull('user_id')
            ->update(['user_id' => $user->id]);

        StorefrontOrder::whereRaw('LOWER(billing_email) = ?', [strtolower($user->email)])
            ->whereNull('user_id')
            ->update(['user_id' => $user->id]);

        Auth::login($user);

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Client Dossier established! Loading your project hub...',
                'redirect' => route('portal'),
            ],
        ]);
    }

    private function handlePortalResetPassword(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('user_login', ''));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Please enter a valid registered email address.'],
            ]);
        }

        Password::sendResetLink(['email' => $email]);

        return response()->json([
            'success' => true,
            'data' => ['message' => 'Password recovery instructions dispatched to your email address.'],
        ]);
    }

    private function handlePortalUpdateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Session expired. Please sign in.'],
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'address_1' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postcode' => ['required', 'string', 'max:20'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => $validator->errors()->first()],
            ], 422);
        }

        $data = $validator->validated();
        $user->update([
            'name' => trim($data['first_name'].' '.$data['last_name']),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
            'address' => trim($data['address_1'].', '.$data['city'].', '.$data['state'].' '.$data['postcode']),
            'billing_address_1' => $data['address_1'],
            'billing_city' => $data['city'],
            'billing_state' => $data['state'],
            'billing_postcode' => $data['postcode'],
        ]);

        return response()->json([
            'success' => true,
            'data' => ['message' => 'Delivery coordinates and client profile saved successfully.'],
        ]);
    }

    private function handleAdminUpdateProduct(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Unauthorized action. Administrator credentials required.'],
            ], 403);
        }

        $productId = (int) $request->input('product_id', 0);
        $updated = FplusCatalog::updateProduct(
            $productId,
            (string) $request->input('regular_price', ''),
            (string) $request->input('sale_price', ''),
            (string) $request->input('stock_status', 'instock')
        );

        if ($updated === null) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Product not found.'],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'message' => sprintf('Material #%d pricing & inventory updated.', $productId),
                'stock_status' => $updated['in_stock'] ? 'instock' : 'outofstock',
                'undo_count' => FplusCatalog::undoCounts()['product'],
            ],
        ]);
    }

    private function handleAdminAddProduct(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Administrator credentials required.'],
            ], 403);
        }

        $title = trim((string) $request->input('title', ''));
        $price = (float) $request->input('price', 0);

        if ($title === '' || $price <= 0) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Please provide both material name and regular price.'],
            ], 422);
        }

        $created = FplusCatalog::addProduct(
            $title,
            $price,
            (string) $request->input('stock_status', 'instock'),
            trim((string) $request->input('description', ''))
        );

        return response()->json([
            'success' => true,
            'data' => [
                'message' => sprintf('"%s" successfully cataloged in store (ID #%d).', $title, $created['id']),
                'product_id' => $created['id'],
            ],
        ]);
    }

    private function handleAdminUpdateOrderStatus(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Administrator credentials required.'],
            ], 403);
        }

        $orderId = (int) $request->input('order_id', 0);
        $status = (string) $request->input('status', 'pending');
        $updated = FplusCatalog::updateOrderStatus($orderId, $status);

        if ($updated === null) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Order not found.'],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'message' => sprintf('Order #%d status updated to %s.', $orderId, strtoupper($status)),
                'status' => $updated['status'],
                'undo_count' => FplusCatalog::undoCounts()['order'],
            ],
        ]);
    }

    private function handleAdminUpdateInquiry(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Administrator credentials required.'],
            ], 403);
        }

        $inquiryId = (int) $request->input('inquiry_id', 0);
        $status = (string) $request->input('status', 'Pending Review');
        $adminNotes = trim((string) $request->input('admin_notes', ''));

        if (! FplusCatalog::updateInquiry($inquiryId, $status, $adminNotes)) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Inquiry not found.'],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'message' => sprintf('Inquiry #%d status updated to "%s" and response recorded.', $inquiryId, $status),
                'undo_count' => FplusCatalog::undoCounts()['inquiry'],
            ],
        ]);
    }

    private function handleAdminDeleteProduct(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Administrator credentials required.'],
            ], 403);
        }

        $productId = (int) $request->input('product_id', 0);
        if (! FplusCatalog::deleteProduct($productId)) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Product not found.'],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'message' => sprintf('Material #%d removed from catalog.', $productId),
                'product_id' => $productId,
                'undo_count' => FplusCatalog::undoCounts()['product'],
            ],
        ]);
    }

    private function handleAdminDeleteOrder(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Administrator credentials required.'],
            ], 403);
        }

        $orderId = (int) $request->input('order_id', 0);
        if (! FplusCatalog::deleteOrder($orderId)) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Order not found.'],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'message' => sprintf('Order #%d removed from records.', $orderId),
                'order_id' => $orderId,
                'undo_count' => FplusCatalog::undoCounts()['order'],
            ],
        ]);
    }

    private function handleAdminDeleteInquiry(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Administrator credentials required.'],
            ], 403);
        }

        $inquiryId = (int) $request->input('inquiry_id', 0);
        if (! FplusCatalog::deleteInquiry($inquiryId)) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Inquiry not found.'],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'message' => sprintf('Inquiry #INQ-%d removed from records.', $inquiryId),
                'inquiry_id' => $inquiryId,
                'undo_count' => FplusCatalog::undoCounts()['inquiry'],
            ],
        ]);
    }

    private function handleAdminUndoAction(Request $request): JsonResponse
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Administrator credentials required.'],
            ], 403);
        }

        $type = (string) $request->input('undo_type', '');
        if (! in_array($type, ['product', 'order', 'inquiry'], true)) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Invalid undo category specified.'],
            ], 422);
        }

        $result = FplusCatalog::undoLastAdminAction($type);
        if ($result === null) {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Nothing to undo in this section.'],
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
