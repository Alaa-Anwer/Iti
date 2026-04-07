<x-layouts.app>
    <x-slot:title>{{ $isAdminView ? 'Admin Orders' : 'My Orders' }}</x-slot:title>

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $isAdminView ? 'Admin Orders' : 'My Orders' }}</h1>
                <p class="text-sm text-slate-500">
                    {{ $isAdminView ? 'All customer orders (admin visibility).' : 'Only your own orders are visible here.' }}
                </p>
            </div>

            <a href="{{ route('orders.create') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                + Create Order
            </a>
        </div>

        <form action="{{ $isAdminView ? route('admin.orders.index') : route('orders.index') }}" method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-4">
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Date</label>
                <input
                    type="date"
                    name="date"
                    value="{{ request('date') }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">All statuses</option>
                    @foreach (['pending', 'processing', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="self-end rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white">Filter</button>
            <a href="{{ $isAdminView ? route('admin.orders.index') : route('orders.index') }}" class="self-end rounded-lg border border-slate-300 px-4 py-2 text-center text-sm font-medium text-slate-700">Reset</a>
        </form>

        <x-order-table :orders="$orders" :isAdminView="$isAdminView" />
    </div>
</x-layouts.app>
