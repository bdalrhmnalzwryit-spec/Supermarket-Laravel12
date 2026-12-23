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
            '���� ������' => [['��� 5 ����', 'GROC-001', 5, 7.5, 20], ['��� 1 ����', 'GROC-002', 1, 1.5, 40]],
            '�������' => [['���� ������', 'DRK-001', .25, .5, 60], ['���� ������', 'DRK-002', .6, 1, 30]],
            '������' => [['���� �����', 'CLN-001', 2, 3, 15]],
            '����� ������' => [['���� 1 ���', 'DAI-001', 1.5, 2, 20]],
        ];
        foreach ($samples as $categoryName => $items) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            foreach ($items as [$name, $sku, $cost, $price, $quantity]) {
                Product::firstOrCreate(['sku' => $sku], [
                    'category_id' => $category->id, 'name' => $name, 'unit' => '����',
                    'cost_price' => $cost, 'selling_price' => $price, 'quantity' => $quantity,
                    'min_stock' => 5, 'is_active' => true,
                ]);
            }
        }
    }
}
