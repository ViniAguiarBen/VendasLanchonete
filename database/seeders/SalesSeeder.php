<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalesSeeder extends Seeder
{
    public function run(): void
    {
        if (Product::count() === 0) {
            $this->command?->warn('Nenhum produto encontrado. Rode o ProductSeeder antes.');
            return;
        }

        $paymentMethods = ['dinheiro', 'pix', 'cartao'];
        $cardTypes = ['credito', 'debito'];

        // 30 dias para trás
        for ($d = 0; $d < 30; $d++) {
            $numSalesToday = rand(3, 12);
            for ($i = 0; $i < $numSalesToday; $i++) {
                DB::transaction(function () use ($d, $paymentMethods, $cardTypes) {
                    $when = now()->subDays($d)->setTime(rand(9, 22), rand(0, 59), rand(0, 59));

                    $itemsCount = rand(1, 4);
                    $products = Product::inRandomOrder()->limit($itemsCount)->get();

                    $totalAmount = 0;
                    foreach ($products as $product) {
                        $totalAmount += $product->price * rand(1, 3);
                    }

                    $isCommunity = (bool) rand(0, 4) === 0; // ~20%
                    if ($isCommunity) {
                        $totalAmount = round($totalAmount * 0.7, 2);
                    }

                    $pm = $paymentMethods[array_rand($paymentMethods)];
                    $card = $pm === 'cartao' ? $cardTypes[array_rand($cardTypes)] : null;

                    $sale = Sale::create([
                        'sale_date' => $when,
                        'total_amount' => $totalAmount,
                        'payment_method' => $pm,
                        'card_type' => $card,
                        'is_community_member' => $isCommunity,
                        'user_id' => 1,
                    ]);

                    foreach ($products as $product) {
                        $qtd = rand(1, 3);
                        SaleItem::create([
                            'sale_id' => $sale->id,
                            'product_id' => $product->id,
                            'quantity' => $qtd,
                            'unit_price' => $product->price,
                            'subtotal' => $product->price * $qtd,
                        ]);
                    }
                });
            }
        }
    }
}


