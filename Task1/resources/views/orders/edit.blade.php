<x-layouts.app>
    <x-slot:title>Edit Order #{{ $order->id }}</x-slot:title>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Edit Order #{{ $order->id }}</h1>
                <p class="text-sm text-slate-500">Update status, date, and items.</p>
            </div>
            <a href="{{ route('orders.show', $order) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Back</a>
        </div>

        <x-order-form :order="$order" :isEdit="true" :products="$products" />
    </div>
</x-layouts.app>
