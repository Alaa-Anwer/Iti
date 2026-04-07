@props(['order' => null, 'isEdit' => false, 'products' => collect()])

<form action="{{ $isEdit ? route('orders.update', $order) : route('orders.store') }}" method="POST" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Status</label>
            <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                @php($status = old('status', $order?->status ?? 'pending'))
                @foreach (['pending', 'processing', 'completed', 'cancelled'] as $value)
                    <option value="{{ $value }}" @selected($status === $value)>{{ ucfirst($value) }}</option>
                @endforeach
            </select>
            @error('status')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-600">Ordered At</label>
            <input type="datetime-local" name="ordered_at" value="{{ old('ordered_at', optional($order?->ordered_at)->format('Y-m-d\\TH:i')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
            @error('ordered_at')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-3">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">Items</p>

        @php($oldItems = old('items', $isEdit && $order ? $order->orderItems->map(fn($item) => ['product_id' => $item->product_id, 'quantity' => $item->quantity])->values()->all() : [
            ['product_id' => '', 'quantity' => 1],
            ['product_id' => '', 'quantity' => 1],
            ['product_id' => '', 'quantity' => 1],
        ]))

        @foreach ($oldItems as $index => $item)
            <div class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs text-slate-600">Product</label>
                    <select name="items[{{ $index }}][product_id]" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <option value="">Select product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected((int) ($item['product_id'] ?? 0) === $product->id)>
                                {{ $product->name }} - {{ number_format((float) $product->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @error("items.$index.product_id")<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs text-slate-600">Quantity</label>
                    <input type="number" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" min="1" placeholder="Quantity" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @error("items.$index.quantity")<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-end text-xs text-slate-500">
                    Product row {{ $index + 1 }}
                </div>
            </div>
        @endforeach
    </div>

    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
        {{ $isEdit ? 'Update Order' : 'Create Order' }}
    </button>
</form>
