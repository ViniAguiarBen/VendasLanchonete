<?php

namespace App\Http\Controllers;

use App\Models\Category;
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
        $topProducts = SaleItem::select('products.name', DB::raw('SUM(sale_items.quantity) as total_quantity'))
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$monthStart, Carbon::now()])
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        // Receita por categoria
        $revenueByCategory = Category::select('categories.name', DB::raw('SUM(sale_items.subtotal) as total_revenue'))
            ->join('products', 'categories.id', '=', 'products.category_id')
            ->join('sale_items', 'products.id', '=', 'sale_items.product_id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$monthStart, Carbon::now()])
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();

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
