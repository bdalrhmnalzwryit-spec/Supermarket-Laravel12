<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class SupermarketSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            'مواد غذائية' => [['أرز 5 كيلو', 'GROC-001', 5, 7.5, 20], ['سكر 1 كيلو', 'GROC-002', 1, 1.5, 40]],
            'مشروبات' => [['مياه معدنية', 'DRK-001', .25, .5, 60], ['عصير برتقال', 'DRK-002', .6, 1, 30]],
            'منظفات' => [['سائل تنظيف', 'CLN-001', 2, 3, 15]],
            'ألبان وأجبان' => [['حليب 1 لتر', 'DAI-001', 1.5, 2, 20]],
        ];

        foreach ($samples as $categoryName => $items) {
            $existingProduct = Product::where('sku', $items[0][1])->first();
            $category = $existingProduct?->category;

            if ($category) {
                $category->update(['name' => $categoryName]);
            } else {
                $category = Category::firstOrCreate(['name' => $categoryName]);
            }

            foreach ($items as [$name, $sku, $cost, $price, $quantity]) {
                $product = Product::firstOrNew(['sku' => $sku]);
                $isNew = ! $product->exists;
                $product->fill([
                    'category_id' => $category->id,
                    'name' => $name,
                    'unit' => 'قطعة',
                    'cost_price' => $cost,
                    'selling_price' => $price,
                    'min_stock' => 5,
                    'is_active' => true,
                ]);
                if ($isNew) {
                    $product->quantity = $quantity;
                }
                $product->save();
            }
        }
    }
}