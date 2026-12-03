<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StorefrontOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    /**
     * Allowed admin-facing order status labels mapped to StorefrontOrder status values.
     *
     * @var array<string, string>
     */
    public const STATUS_MAP = [
        'Pending' => 'pending',
        'Out for Delivery' => 'wc-delivery',
        'Completed' => 'completed',
    ];

    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $query = StorefrontOrder::with('items')->orderByDesc('id');
        if (is_string($statusFilter) && isset(self::STATUS_MAP[$statusFilter])) {
            $mapped = self::STATUS_MAP[$statusFilter];
            if ($statusFilter === 'Pending') {
                $query->whereIn('status', ['pending', 'processing']);
            } elseif ($statusFilter === 'Out for Delivery') {
                $query->whereIn('status', ['wc-delivery', 'delivery', 'on-hold']);
            } else {
                $query->where('status', $mapped);
            }
        }

        return view('admin.orders.index', [
            'orders' => $query->paginate(15)->withQueryString(),
            'statusOptions' => array_keys(self::STATUS_MAP),
            'activeStatus' => $statusFilter,
        ]);
    }

    public function update(Request $request, StorefrontOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(array_keys(self::STATUS_MAP))],
        ]);

        $order->update([
            'status' => self::STATUS_MAP[$validated['status']],
        ]);

        return redirect()
            ->route('admin.orders.index', array_filter([
                'status' => $request->input('status_filter'),
            ]))
            ->with('admin_success', sprintf('Order #%d status updated to "%s".', $order->id, $validated['status']));
    }

    public static function displayStatus(string $rawStatus): string
    {
        $clean = str_replace('wc-', '', strtolower($rawStatus));

        return match ($clean) {
            'delivery', 'on-hold' => 'Out for Delivery',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => 'Pending',
        };
    }
}
