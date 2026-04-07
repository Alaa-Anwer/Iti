<x-layouts.app>
    <x-slot:title>{{ $product->name }}</x-slot:title>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold text-slate-900">{{ $product->name }}</h1>

            <div class="flex items-center gap-2">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('products.edit', $product) }}" class="rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white">Delete</button>
                        </form>
                    @endif
                @endauth
                <a href="{{ route('products.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Back</a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-600"><span class="font-semibold text-slate-800">Category:</span> {{ $product->category?->name }}</p>
            <p class="mt-2 text-sm text-slate-600"><span class="font-semibold text-slate-800">Price:</span> {{ number_format((float) $product->price, 2) }}</p>
        </div>
    </div>
</x-layouts.app>
