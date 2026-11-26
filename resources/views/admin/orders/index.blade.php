<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-mono uppercase tracking-wider text-red-600 font-semibold">
                    F+ Construction &middot; Admin Backoffice
                </p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manage Material Orders
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.nav')

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.orders.index') }}"
                   class="px-3 py-1.5 rounded-full text-xs font-semibold {{ !$activeStatus ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200' }}">
                    All Orders
                </a>
                @foreach ($statusOptions as $option)
                    <a href="{{ route('admin.orders.index', ['status' => $option]) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $activeStatus === $option ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200' }}">
                        {{ $option }}
                    </a>
                @endforeach
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Order #</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Customer</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Materials</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Total</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Fulfillment Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($orders as $order)
                                @php
                                    $currentDisplayStatus = \App\Http\Controllers\Admin\AdminOrderController::displayStatus($order->status);
                                @endphp
                                <tr class="align-top">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="font-mono font-semibold text-gray-900">#{{ $order->id }}</div>
                                        <div class="text-xs text-gray-500">{{ ($order->placed_at ?? $order->created_at)?->format('M j, Y g:i A') }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="font-semibold text-gray-900">{{ trim($order->billing_first_name.' '.$order->billing_last_name) }}</div>
                                        <div class="text-xs text-gray-600">{{ $order->billing_email }}</div>
                                        <div class="text-xs text-gray-500">{{ $order->billing_phone }}</div>
                                        <div class="text-xs text-gray-500 mt-1">{{ $order->billing_address_1 }}, {{ $order->billing_city }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <ul class="text-xs text-gray-700 space-y-1">
                                            @foreach ($order->items as $item)
                                                <li>{{ $item->quantity }}x {{ $item->name }} (₱{{ number_format((float) $item->line_total, 2) }})</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap font-semibold text-gray-900">
                                        ₱{{ number_format((float) $order->total_amount, 2) }}
                                    </td>
                                    <td class="px-4 py-4 min-w-[220px]">
                                        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            @if ($activeStatus)
                                                <input type="hidden" name="status_filter" value="{{ $activeStatus }}">
                                            @endif
                                            <select name="status" class="rounded-md border-gray-300 text-xs shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                                @foreach ($statusOptions as $option)
                                                    <option value="{{ $option }}" @selected($currentDisplayStatus === $option)>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="inline-flex items-center rounded-md bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-800 transition">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">No material orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($orders->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
