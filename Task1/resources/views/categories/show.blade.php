<x-layouts.app>
    <x-slot:title>{{ $category->name }}</x-slot:title>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold text-slate-900">{{ $category->name }}</h1>

            <div class="flex items-center gap-2">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('categories.edit', $category) }}" class="rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700">Edit</a>
                    @endif
                @endauth
                <a href="{{ route('categories.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Back</a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-semibold text-slate-800">Products in this category</p>

            <ul class="mt-3 space-y-2">
                @forelse ($category->products as $product)
                    <li class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                        {{ $product->name }} - {{ number_format((float) $product->price, 2) }}
                    </li>
                @empty
                    <li class="text-sm text-slate-500">No products found for this category.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-layouts.app>
