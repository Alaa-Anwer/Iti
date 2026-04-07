<x-layouts.app>
    <x-slot:title>Order #{{ $order->id }}</x-slot:title>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-semibold text-slate-900">Order #{{ $order->id }}</h1>
            <div class="flex items-center gap-2">
                @can('update', $order)
                    <a href="{{ route('orders.edit', $order) }}" class="rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700">Edit</a>
                @endcan
                <a href="{{ route('orders.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Back</a>
            </div>
        </div>

        <div class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Owner</p>
                <p class="text-sm font-medium text-slate-800">{{ $order->user->name }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Status</p>
                <p class="text-sm font-medium text-slate-800">{{ ucfirst($order->status) }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Date</p>
                <p class="text-sm font-medium text-slate-800">{{ optional($order->ordered_at)->format('Y-m-d H:i') }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500">Total</p>
                <p class="text-sm font-semibold text-slate-900">{{ number_format((float) $order->total_amount, 2) }}</p>
            </div>
        </div>

        <x-order-items :items="$order->orderItems" />

        @can('delete', $order)
            <form action="{{ route('orders.destroy', $order) }}" method="POST" class="rounded-xl border border-rose-200 bg-rose-50 p-4" onsubmit="return confirm('Delete this order?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white">Delete Order</button>
            </form>
        @endcan
    </div>
</x-layouts.app>
