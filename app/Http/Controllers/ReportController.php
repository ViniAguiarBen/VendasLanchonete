<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function period(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $sales = Sale::whereBetween('sale_date', [$startDate, $endDate])
            ->with(['user', 'saleItems.product'])
            ->orderBy('sale_date', 'desc')
            ->get();

        $totalRevenue = $sales->sum('total_amount');
        $totalSales = $sales->count();
        $averageTicket = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        $paymentMethods = Sale::select('payment_method', DB::raw('SUM(total_amount) as total'))
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->groupBy('payment_method')
            ->get();

        return view('reports.period', compact(
            'sales',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalSales',
            'averageTicket',
            'paymentMethods'
        ));
    }

    public function category(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $categoryStats = Category::select(
            'categories.name',
            DB::raw('COUNT(DISTINCT sales.id) as total_sales'),
            DB::raw('SUM(sale_items.quantity) as total_quantity'),
            DB::raw('SUM(sale_items.subtotal) as total_revenue')
        )
            ->join('products', 'categories.id', '=', 'products.category_id')
            ->join('sale_items', 'products.id', '=', 'sale_items.product_id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$startDate, $endDate])
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();

        return view('reports.category', compact('categoryStats', 'startDate', 'endDate'));
    }

    public function paymentMethod(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $paymentStats = Sale::select(
            'payment_method',
            'card_type',
            DB::raw('COUNT(*) as total_sales'),
            DB::raw('SUM(total_amount) as total_revenue'),
            DB::raw('AVG(total_amount) as average_ticket')
        )
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->groupBy('payment_method', 'card_type')
            ->orderByDesc('total_revenue')
            ->get();

        return view('reports.payment_method', compact('paymentStats', 'startDate', 'endDate'));
    }

    public function products(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $productStats = SaleItem::select(
            'products.name',
            'categories.name as category_name',
            DB::raw('SUM(sale_items.quantity) as total_quantity'),
            DB::raw('SUM(sale_items.subtotal) as total_revenue'),
            DB::raw('COUNT(DISTINCT sales.id) as total_sales')
        )
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->whereBetween('sales.sale_date', [$startDate, $endDate])
            ->groupBy('products.id', 'products.name', 'categories.name')
            ->orderByDesc('total_quantity')
            ->get();

        return view('reports.products', compact('productStats', 'startDate', 'endDate'));
    }
}
