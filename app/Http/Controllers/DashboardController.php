<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();

        // Resumo de vendas por período
        $dailySales = Sale::whereDate('sale_date', $today)->sum('total_amount');
        $weeklySales = Sale::whereBetween('sale_date', [$weekStart, Carbon::now()])->sum('total_amount');
        $monthlySales = Sale::whereBetween('sale_date', [$monthStart, Carbon::now()])->sum('total_amount');

        // Total por forma de pagamento
        $paymentMethods = Sale::select('payment_method', DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        // Produtos mais vendidos (Top 10)
        $topProducts = SaleItem::select('products.name', 'products.category', DB::raw('SUM(sale_items.quantity) as total_quantity'))
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$monthStart, Carbon::now()])
            ->groupBy('products.id', 'products.name', 'products.category')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        // Receita por categoria (calculada por palavras-chave)
        $revenueByCategory = SaleItem::select('products.category', DB::raw('SUM(sale_items.subtotal) as total_revenue'))
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$monthStart, Carbon::now()])
            ->whereNotNull('products.category')
            ->groupBy('products.category')
            ->orderByDesc('total_revenue')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'name' => $item->category,
                    'total_revenue' => $item->total_revenue
                ];
            });

        // Vendas recentes
        $recentSales = Sale::with(['user', 'saleItems.product'])
            ->orderBy('sale_date', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'dailySales',
            'weeklySales',
            'monthlySales',
            'paymentMethods',
            'topProducts',
            'revenueByCategory',
            'recentSales'
        ));
    }
}
