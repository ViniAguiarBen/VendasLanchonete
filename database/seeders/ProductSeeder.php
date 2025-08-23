<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'X-Burger',
                'description' => 'Hambúrguer com queijo, alface e tomate',
                'price' => 15.90,
                'category' => 'Lanches',
                'is_active' => true,
            ],
            [
                'name' => 'X-Bacon',
                'description' => 'Hambúrguer com bacon, queijo e alface',
                'price' => 18.90,
                'category' => 'Lanches',
                'is_active' => true,
            ],
            [
                'name' => 'Batata Frita',
                'description' => 'Porção de batatas fritas crocantes',
                'price' => 12.90,
                'category' => 'Acompanhamentos',
                'is_active' => true,
            ],
            [
                'name' => 'Refrigerante Cola',
                'description' => 'Refrigerante cola 350ml',
                'price' => 6.90,
                'category' => 'Bebidas',
                'is_active' => true,
            ],
            [
                'name' => 'Suco Natural',
                'description' => 'Suco natural de laranja 300ml',
                'price' => 8.90,
                'category' => 'Bebidas',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
