<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-mono uppercase tracking-wider text-red-600 font-semibold">
                    F+ Construction &middot; Admin Backoffice
                </p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Manage Catalog Items
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @include('admin.partials.nav')

            <!-- Add New Catalog Item -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Add New Catalog Item</h3>

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-xs text-red-800">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.catalog.store') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                    @csrf
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Item Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Holcim Excel Cement 40kg"
                               class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Category *</label>
                        <select name="category" required class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            @foreach ($categories as $key => $meta)
                                <option value="{{ $key }}" @selected(old('category', 'all') === $key)>{{ $meta['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Regular Price (₱) *</label>
                        <input type="number" step="0.01" min="0.01" name="regular_price" value="{{ old('regular_price') }}" required
                               class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500" />
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Sale Price (₱)</label>
                        <input type="number" step="0.01" min="0.01" name="sale_price" value="{{ old('sale_price') }}"
                               class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500" />
                    </div>

                    <div>
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-gray-700 mb-2">
                            <input type="checkbox" name="in_stock" value="1" checked class="rounded border-gray-300 text-amber-600 focus:ring-amber-500" />
                            In Stock
                        </label>
                        <button type="submit" class="w-full rounded-md bg-amber-600 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-amber-700 transition">
                            + Add Item
                        </button>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-gray-700 mb-1">SKU (Optional)</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" placeholder="e.g. CEM-HOL-40"
                               class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500" />
                    </div>

                    <div class="md:col-span-4">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Description (Optional)</label>
                        <input type="text" name="description" value="{{ old('description') }}" placeholder="Short specification or yard availability notes"
                               class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500" />
                    </div>
                </form>
            </div>

            <!-- Catalog Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">ID / SKU</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Product</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Pricing</th>
                                <th class="px-4 py-3 text-left text-xs font-mono uppercase text-gray-500">Stock</th>
                                <th class="px-4 py-3 text-right text-xs font-mono uppercase text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($products as $product)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="font-mono font-semibold text-gray-900">#{{ $product->id }}</div>
                                        <div class="text-xs text-gray-500">{{ $product->sku }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-gray-900">{{ $product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $product->slug }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-700">
                                        {{ $product->category_label }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="font-semibold text-gray-900">₱{{ number_format((float) $product->price, 2) }}</div>
                                        @if ($product->sale_price !== null)
                                            <div class="text-xs text-gray-400 line-through">₱{{ number_format((float) $product->regular_price, 2) }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->in_stock ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $product->in_stock ? 'In Stock' : 'Out of Stock' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right space-x-2">
                                        <a href="{{ route('admin.catalog.edit', $product) }}"
                                           class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                            Edit
                                        </a>
                                        @if ($product->id !== 96)
                                            <form method="POST" action="{{ route('admin.catalog.destroy', $product) }}" class="inline" onsubmit="return confirm('Remove this catalog item?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">No catalog items found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($products->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
