<div class="flex flex-wrap items-center gap-2 border-b border-gray-200 pb-4 mb-6">
    <a href="{{ route('admin.dashboard') }}"
       class="px-4 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Overview
    </a>
    <a href="{{ route('admin.inquiries.index') }}"
       class="px-4 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('admin.inquiries.*') ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Inquiries &amp; Leads
    </a>
    <a href="{{ route('admin.orders.index') }}"
       class="px-4 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Material Orders
    </a>
    <a href="{{ route('admin.catalog.index') }}"
       class="px-4 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('admin.catalog.*') ? 'bg-gray-900 text-white' : 'bg-white text-gray-700 border border-gray-200 hover:bg-gray-50' }}">
        Catalog Items
    </a>
    <a href="{{ route('inquiry.index') }}"
       target="_blank"
       class="ms-auto px-3 py-2 rounded-md text-xs font-mono uppercase tracking-wider text-amber-700 bg-amber-50 border border-amber-200 hover:bg-amber-100 transition">
        View /inquiry &rarr;
    </a>
</div>

@if (session('admin_success'))
    <div class="mb-6 rounded-md bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">
        {{ session('admin_success') }}
    </div>
@endif

@if (session('admin_error'))
    <div class="mb-6 rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-800">
        {{ session('admin_error') }}
    </div>
@endif
