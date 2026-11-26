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

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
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

            <!-- Team Module Handoff Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Material Supply &amp; Orders</h3>
                        <span class="rounded bg-amber-100 px-2.5 py-0.5 text-xs font-mono font-medium text-amber-800">
                            Member 3 Module
                        </span>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">
                        Reserved integration slot for construction supply catalog management (Portland Cement, Washed River Sand, Crushed 3/4" Gravel), stock control, and dispatch order fulfillment.
                    </p>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Quote Inquiries &amp; Services CRUD</h3>
                        <span class="rounded bg-blue-100 px-2.5 py-0.5 text-xs font-mono font-medium text-blue-800">
                            Member 4 Module
                        </span>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">
                        Reserved integration slot for BOQ estimator submissions, client consultation requests, status tracking (<code class="text-xs">pending</code> &rarr; <code class="text-xs">quoted</code> &rarr; <code class="text-xs">closed</code>), and construction service tiers.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
