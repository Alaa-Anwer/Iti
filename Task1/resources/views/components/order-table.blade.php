@props(['orders', 'isAdminView' => false])

<div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <table class="min-w-full divide-y divide-slate-200">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Total</th>
                @if ($isAdminView)
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Owner</th>
                @endif
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Actions</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
        @forelse ($orders as $order)
            <tr>
                <td class="px-4 py-3 text-sm text-slate-700">#{{ $order->id }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ optional($order->ordered_at)->format('Y-m-d') }}</td>
                <td class="px-4 py-3 text-sm text-slate-700">{{ $order->status }}</td>
                <td class="px-4 py-3 text-sm font-medium text-slate-700">{{ number_format((float) $order->total_amount, 2) }}</td>
                @if ($isAdminView)
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $order->user->name }} (#{{ $order->user_id }})</td>
                @endif
                <td class="px-4 py-3 text-right">
                    <div class="flex flex-wrap justify-end gap-2">
                        @can('view', $order)
                            <a href="{{ route('orders.show', $order) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">View</a>
                        @endcan

                        @can('update', $order)
                            <a href="{{ route('orders.edit', $order) }}" class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-100">Edit</a>
                        @endcan

                        @can('delete', $order)
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete this order?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100">Delete</button>
                            </form>
                        @endcan
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ $isAdminView ? 6 : 5 }}" class="px-4 py-6 text-center text-sm text-slate-500">No orders found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="border-t border-slate-200 p-4">
        {{ $orders->links() }}
    </div>
</div>
