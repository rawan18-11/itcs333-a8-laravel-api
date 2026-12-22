<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Pen', 'price' => 1.5, 'stock' => 20],
            ['name' => 'Notebook', 'price' => 3.5, 'stock' => 15],
            ['name' => 'Eraser', 'price' => 0.5, 'stock' => 30],
            ['name' => 'Pencil', 'price' => 1, 'stock' => 25],
            ['name' => 'Ruler', 'price' => 2, 'stock' => 10]
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
