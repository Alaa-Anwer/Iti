<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Order::class);

        $orders = $this->baseOrderQuery($request)
            ->where('user_id', (int) $request->user()->id)
            ->latest('ordered_at')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'products' => Product::query()->select(['id', 'name', 'price'])->orderBy('name')->get(),
            'isAdminView' => false,
        ]);
    }

    public function adminIndex(Request $request): View
    {
        $orders = $this->baseOrderQuery($request)
            ->latest('ordered_at')
            ->paginate(15)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'products' => Product::query()->select(['id', 'name', 'price'])->orderBy('name')->get(),
            'isAdminView' => true,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Order::class);

        return view('orders.create', [
            'products' => Product::query()->select(['id', 'name', 'price'])->orderBy('name')->get(),
        ]);
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $this->authorize('create', Order::class);
        $userId = (int) $request->user()->id;

        DB::transaction(function () use ($request, $userId): void {
            $validated = $request->validated();
            $payload = $this->buildItemsPayload(collect($validated['items']));

            $order = new Order([
                'status' => $validated['status'],
                'ordered_at' => $validated['ordered_at'] ?? now(),
                'total_amount' => $payload['total_amount'],
            ]);

            $order->user_id = $userId;
            $order->save();

            $order->orderItems()->createMany($payload['items']);
        });

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load([
            'user:id,name,email',
            'orderItems:id,order_id,product_id,quantity,unit_price,line_total',
            'orderItems.product:id,name',
        ]);

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function edit(Order $order): View
    {
        $this->authorize('update', $order);

        $order->load('orderItems');

        return view('orders.edit', [
            'order' => $order,
            'products' => Product::query()->select(['id', 'name', 'price'])->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        DB::transaction(function () use ($request, $order): void {
            $validated = $request->validated();
            $payload = $this->buildItemsPayload(collect($validated['items']));

            $order->update([
                'status' => $validated['status'],
                'ordered_at' => $validated['ordered_at'] ?? $order->ordered_at,
                'total_amount' => $payload['total_amount'],
            ]);

            $order->orderItems()->delete();
            $order->orderItems()->createMany($payload['items']);
        });

        return redirect()->route('orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $this->authorize('delete', $order);

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }

    private function baseOrderQuery(Request $request)
    {
        return Order::query()
            ->select(['id', 'user_id', 'status', 'ordered_at', 'total_amount', 'created_at'])
            ->with([
                'user:id,name',
                'orderItems:id,order_id,product_id,quantity,unit_price,line_total',
                'orderItems.product:id,name',
            ])
            ->when($request->filled('date'), function ($query) use ($request) {
                $query->whereDate('ordered_at', Carbon::parse((string) $request->string('date')));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', (string) $request->string('status'));
            });
    }

    /**
     * @param Collection<int, array{product_id:int,quantity:int}> $items
     * @return array{items: array<int, array{product_id:int,quantity:int,unit_price:float,line_total:float}>, total_amount: float}
     */
    private function buildItemsPayload(Collection $items): array
    {
        $products = Product::query()
            ->whereIn('id', $items->pluck('product_id')->all())
            ->pluck('price', 'id');

        $mapped = $items->map(function (array $item) use ($products): array {
            $unitPrice = (float) ($products[$item['product_id']] ?? 0);
            $quantity = (int) $item['quantity'];

            return [
                'product_id' => (int) $item['product_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $unitPrice * $quantity,
            ];
        })->values();

        return [
            'items' => $mapped->all(),
            'total_amount' => (float) $mapped->sum('line_total'),
        ];
    }
}
