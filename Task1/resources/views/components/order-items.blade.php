@props(['items', 'compact' => false])

@if ($compact)
    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">{{ $items->count() }} items</span>
@else
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Product</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Quantity</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Unit Price</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Line Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @foreach ($items as $item)
                <tr>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $item->product->name }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ $item->quantity }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="px-4 py-3 text-sm text-slate-700">{{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot class="bg-slate-50">
                <tr>
                    <td colspan="3" class="px-4 py-3 text-right text-sm font-semibold text-slate-700">Total</td>
                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ number_format((float) $items->sum('line_total'), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endif
