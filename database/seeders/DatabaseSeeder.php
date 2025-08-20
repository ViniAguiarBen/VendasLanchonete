<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar usuário administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@lanchonete.com',
            'password' => Hash::make('password'),
        ]);

        // Criar categorias
        $categories = [
            [
                'name' => 'Bebidas',
                'description' => 'Refrigerantes, sucos, água e outras bebidas',
                'is_active' => true,
            ],
            [
                'name' => 'Alimentação',
                'description' => 'Lanches, pratos principais e sobremesas',
                'is_active' => true,
            ],
            [
                'name' => 'Promoções',
                'description' => 'Combos e ofertas especiais',
                'is_active' => true,
            ],
            [
                'name' => 'Outros',
                'description' => 'Extras, condimentos e outros itens',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Criar produtos
        $products = [
            // Bebidas
            [
                'name' => 'Refrigerante Cola',
                'description' => 'Refrigerante cola 350ml',
                'price' => 5.50,
                'category_id' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Suco de Laranja',
                'description' => 'Suco natural de laranja 300ml',
                'price' => 4.00,
                'category_id' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Água Mineral',
                'description' => 'Água mineral 500ml',
                'price' => 2.50,
                'category_id' => 1,
                'is_active' => true,
            ],

            // Alimentação
            [
                'name' => 'X-Burger',
                'description' => 'Hambúrguer com queijo, alface e tomate',
                'price' => 12.00,
                'category_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'X-Salada',
                'description' => 'Hambúrguer com queijo, alface, tomate e cebola',
                'price' => 14.00,
                'category_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Batata Frita',
                'description' => 'Porção de batatas fritas crocantes',
                'price' => 8.00,
                'category_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Sorvete',
                'description' => 'Sorvete de creme com calda',
                'price' => 6.00,
                'category_id' => 2,
                'is_active' => true,
            ],

            // Promoções
            [
                'name' => 'Combo X-Burger + Batata + Refri',
                'description' => 'X-Burger, batata frita e refrigerante',
                'price' => 20.00,
                'category_id' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Combo X-Salada + Batata + Suco',
                'description' => 'X-Salada, batata frita e suco natural',
                'price' => 25.00,
                'category_id' => 3,
                'is_active' => true,
            ],

            // Outros
            [
                'name' => 'Ketchup',
                'description' => 'Sachê de ketchup',
                'price' => 1.00,
                'category_id' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Maionese',
                'description' => 'Sachê de maionese',
                'price' => 1.00,
                'category_id' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}
