<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook',    'price' => 3.50,  'stock' => 25],
            ['name' => 'Pen',         'price' => 1.25,  'stock' => 100],
            ['name' => 'Pencil',      'price' => 0.75,  'stock' => 150],
            ['name' => 'Eraser',      'price' => 0.50,  'stock' => 80],
            ['name' => 'Highlighter', 'price' => 2.00,  'stock' => 40],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
