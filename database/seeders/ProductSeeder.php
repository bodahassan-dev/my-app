<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['f1', 'Floral Summer Shirt', 78],
            ['f2', 'Palm Breeze Shirt', 65],
            ['f3', 'Navy Rose Shirt', 72],
            ['f4', 'Rust Overshirt', 88],
            ['f5', 'Sunset Print Shirt', 69],
            ['f6', 'Olive Linen Shirt', 74],
            ['f7', 'Blue Wave Shirt', 62],
            ['f8', 'Classic White Tee', 45],
            ['n1', 'Graphic Cotton Tee', 52],
            ['n2', 'Striped Casual Shirt', 67],
            ['n3', 'Denim Look Shirt', 81],
            ['n4', 'Tropical Print Shirt', 76],
            ['n5', 'Minimal Black Tee', 48],
            ['n6', 'Sand Linen Shirt', 71],
            ['n7', 'Retro Pattern Shirt', 79],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(
                ['slug' => Str::slug($item[1])],
                ['name' => $item[1], 'brand' => 'Boda', 'price' => $item[2], 'image' => $item[0].'.jpg']
            );
        }
    }
}