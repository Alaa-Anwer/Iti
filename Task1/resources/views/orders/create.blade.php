<x-layouts.app>
    <x-slot:title>Create Order</x-slot:title>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Create Order</h1>
                <p class="text-sm text-slate-500">The order will be assigned automatically to the logged-in user.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Back</a>
        </div>

        <x-order-form :products="$products" />
    </div>
</x-layouts.app>
