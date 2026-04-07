<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productIds = Product::query()->pluck('id');

        User::query()->pluck('id')->each(function (int $userId) use ($productIds): void {
            Order::factory()
                ->count(fake()->numberBetween(2, 5))
                ->has(OrderItem::factory()->count(3))
                ->create(['user_id' => $userId])
                ->each(function (Order $order) use ($productIds): void {
                    $order->orderItems()->each(function (OrderItem $item) use ($productIds): void {
                        $productId = $productIds->random();
                        $product = Product::query()->findOrFail($productId);
                        $quantity = $item->quantity;

                        $item->update([
                            'product_id' => $product->id,
                            'unit_price' => $product->price,
                            'line_total' => $product->price * $quantity,
                        ]);
                    });

                    $order->update([
                        'total_amount' => $order->orderItems()->sum('line_total'),
                    ]);
                });
        });
    }
}
