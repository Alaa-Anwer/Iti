<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::query()->firstOrFail();

        Product::query()->delete();

        Product::factory()
            ->count(4)
            ->for($category)
            ->create();
    }
}
