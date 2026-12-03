<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-mono uppercase tracking-wider text-red-600 font-semibold">
                    F+ Construction &middot; Restricted Backoffice
                </p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Admin Portal') }}
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('portal') }}"
                   class="inline-flex items-center rounded-md bg-amber-600 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-700 transition">
                    Open Operations Console &rarr;
                </a>
                <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                    {{ auth()->user()->role?->label() ?? 'Administrator' }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.nav')

            <!-- User & Role Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="text-xs font-mono uppercase tracking-wider text-gray-500">Total Users</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalUsers }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="text-xs font-mono uppercase tracking-wider text-gray-500">Administrators</div>
                    <div class="mt-2 text-3xl font-bold text-red-600">{{ $adminCount }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="text-xs font-mono uppercase tracking-wider text-gray-500">Operations Staff</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $staffCount }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="text-xs font-mono uppercase tracking-wider text-gray-500">Clients &amp; Contractors</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $clientCount }}</div>
                </div>
            </div>

            <!-- Operations Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('admin.inquiries.index') }}" class="block bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100 hover:border-blue-300 transition">
                    <div class="flex items-center justify-between">
                        <div class="text-xs font-mono uppercase tracking-wider text-gray-500">Quote Inquiries</div>
                        <span class="rounded bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-800">{{ $newInquiryCount }} New</span>
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $inquiryCount }}</div>
                    <p class="mt-2 text-xs text-blue-600 font-medium">Manage leads &amp; status &rarr;</p>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="block bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100 hover:border-amber-300 transition">
                    <div class="flex items-center justify-between">
                        <div class="text-xs font-mono uppercase tracking-wider text-gray-500">Material Orders</div>
                        <span class="rounded bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-800">{{ $pendingOrderCount }} Pending</span>
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $orderCount }}</div>
                    <p class="mt-2 text-xs text-amber-700 font-medium">Update dispatch &amp; delivery &rarr;</p>
                </a>

                <a href="{{ route('admin.catalog.index') }}" class="block bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100 hover:border-emerald-300 transition">
                    <div class="flex items-center justify-between">
                        <div class="text-xs font-mono uppercase tracking-wider text-gray-500">Catalog Items</div>
                        <span class="rounded bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Active</span>
                    </div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $catalogCount }}</div>
                    <p class="mt-2 text-xs text-emerald-700 font-medium">Add, edit &amp; manage materials &rarr;</p>
                </a>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-semibold text-gray-900">Recent Quote Inquiries</h3>
                        <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-medium text-blue-600 hover:underline">View all</a>
                    </div>
                    @forelse ($recentInquiries as $inquiry)
                        <div class="py-3 border-t border-gray-100 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <div class="font-medium text-gray-900">{{ $inquiry->client_name }} &middot; {{ $inquiry->service_type }}</div>
                                <div class="text-xs text-gray-500">{{ $inquiry->client_email }}</div>
                            </div>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold bg-gray-100 text-gray-800">
                                {{ $inquiry->status }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 py-4 border-t border-gray-100">No inquiries submitted yet.</p>
                    @endforelse
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-base font-semibold text-gray-900">Recent Material Orders</h3>
                        <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-amber-700 hover:underline">View all</a>
                    </div>
                    @forelse ($recentOrders as $order)
                        <div class="py-3 border-t border-gray-100 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <div class="font-medium text-gray-900">Order #{{ $order->id }} &middot; {{ trim($order->billing_first_name.' '.$order->billing_last_name) }}</div>
                                <div class="text-xs text-gray-500">₱{{ number_format((float) $order->total_amount, 2) }}</div>
                            </div>
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold bg-amber-50 text-amber-800">
                                {{ \App\Http\Controllers\Admin\AdminOrderController::displayStatus($order->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 py-4 border-t border-gray-100">No material orders placed yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
