<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\StorefrontOrder;
use App\Models\StorefrontProduct;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'adminCount' => User::where('role', UserRole::ADMIN)->count(),
            'staffCount' => User::where('role', UserRole::STAFF)->count(),
            'clientCount' => User::where('role', UserRole::CLIENT)->count(),
            'inquiryCount' => Inquiry::count(),
            'newInquiryCount' => Inquiry::where('status', 'New')->count(),
            'orderCount' => StorefrontOrder::count(),
            'pendingOrderCount' => StorefrontOrder::whereIn('status', ['pending', 'processing'])->count(),
            'catalogCount' => StorefrontProduct::count(),
            'recentInquiries' => Inquiry::latest()->take(5)->get(),
            'recentOrders' => StorefrontOrder::with('items')->orderByDesc('id')->take(5)->get(),
        ]);
    }
}
