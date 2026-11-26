<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use App\Support\FplusCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(Request $request): View|RedirectResponse
    {
        if ($request->filled('add-to-cart')) {
            FplusCatalog::addToCart((int) $request->query('add-to-cart'));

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
            FplusCatalog::addToCart((int) $request->query('add-to-cart'));

            return redirect()->route('shop.index');
        }

        return view('shop.index', [
            'products' => FplusCatalog::materials(),
        ]);
    }

    public function product(Request $request, string $slug): View|RedirectResponse
    {
        $product = FplusCatalog::findBySlug($slug);
        abort_if($product === null, 404);

        if ($request->filled('add-to-cart')) {
            $qty = max(1, (int) $request->query('quantity', 1));
            FplusCatalog::addToCart((int) $request->query('add-to-cart'), $qty);

            return redirect()->route('products.show', $slug);
        }

        $related = array_values(array_filter(
            FplusCatalog::materials(),
            fn (array $item): bool => $item['id'] !== $product['id']
        ));

        return view('shop.show', [
            'product' => $product,
            'relatedProducts' => array_slice($related, 0, 3),
        ]);
    }

    public function cart(Request $request): View|RedirectResponse
    {
        if ($request->filled('add-to-cart')) {
            $qty = max(1, (int) $request->query('quantity', 1));
            FplusCatalog::addToCart((int) $request->query('add-to-cart'), $qty);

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
            FplusCatalog::addToCart((int) $request->query('add-to-cart'), $qty);

            return redirect()->route('checkout.index');
        }

        $orderId = (int) $request->query('order', 0);
        $confirmedOrder = null;

        if ($orderId > 0) {
            foreach (FplusCatalog::orders() as $order) {
                if ((int) $order['id'] === $orderId) {
                    $confirmedOrder = $order;
                    break;
                }
            }
        }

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

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'string', 'max:100'],
        ]);

        $order = FplusCatalog::addOrder($validated, $cartItems);
        FplusCatalog::clearCart();

        return redirect()->route('checkout.index', ['order' => $order['id']]);
    }

    public function portal(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user !== null && $user->isAdmin();
        $adminView = $isAdmin && $request->query('view') !== 'client';

        $allOrders = FplusCatalog::orders();
        $allInquiries = FplusCatalog::inquiries();

        $userOrders = $user
            ? array_values(array_filter(
                $allOrders,
                fn (array $order): bool => strtolower($order['customer_email']) === strtolower($user->email)
            ))
            : [];

        $userInquiries = $user
            ? array_values(array_filter(
                $allInquiries,
                fn (array $inq): bool => strtolower($inq['client_email']) === strtolower($user->email)
            ))
            : [];

        return view('portal.index', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'adminView' => $adminView,
            'adminProducts' => FplusCatalog::materials(),
            'adminOrders' => $allOrders,
            'adminInquiries' => $allInquiries,
            'userOrders' => $userOrders,
            'userInquiries' => $userInquiries,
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
            'gwapo_portal_update_order_status' => $this->handleAdminUpdateOrderStatus($request),
            'gwapo_portal_update_inquiry' => $this->handleAdminUpdateInquiry($request),
            default => response()->json(['success' => false, 'data' => ['message' => 'Unknown action.']], 400),
        };
    }

    private function handleCartAjax(Request $request): JsonResponse
    {
        $subAction = (string) $request->input('sub_action', '');

        if ($subAction === 'add_item') {
            $productId = (int) $request->input('product_id', 0);
            $quantity = max(1, (int) $request->input('quantity', 1));
            $key = FplusCatalog::addToCart($productId, $quantity);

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
            'project_notes' => ['required', 'string', 'max:3000'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'data' => ['message' => $validator->errors()->first()],
            ], 422);
        }

        $record = FplusCatalog::addInquiry($validator->validated());

        return response()->json([
            'success' => true,
            'data' => [
                'message' => 'Dispatch logged! Your request was routed directly to jcjamesula@gmail.com and recorded in your Client Dossier.',
                'inquiry_id' => $record['id'],
            ],
        ]);
    }

    private function handlePortalLogin(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('username', ''));
        $password = (string) $request->input('password', '');
        $remember = $request->input('remember') === 'forever';

        if ($email === '' || $password === '') {
            return response()->json([
                'success' => false,
                'data' => ['message' => 'Please provide both email address and password.'],
            ]);
        }

        if (! Auth::attempt(['email' => $email, 'password' => $password, 'is_active' => true], $remember)) {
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
            'email' => $data['email'],
            'phone' => $data['phone'],
            'company_name' => $data['last_name'],
            'role' => UserRole::CLIENT,
            'role_id' => $clientRoleId,
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => Hash::make($data['password']),
        ]);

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
            'phone' => $data['phone'],
            'address' => trim($data['address_1'].', '.$data['city'].', '.$data['state'].' '.$data['postcode']),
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
                'data' => ['message' => 'Please provide both material name and valid regular price.'],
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
            ],
        ]);
    }
}
