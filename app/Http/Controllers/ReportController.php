<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Exibe a página de relatórios com filtros por período.
     */
    public function index(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $filteredSales = Sale::query()
            ->when($startDate && $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereBetween('sale_date', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay(),
                ]);
            });

        $daily = (clone $filteredSales)
            ->select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('COUNT(*) as num_sales'),
                DB::raw('SUM(total_amount) as total_amount')
            )
            ->groupBy(DB::raw('DATE(sale_date)'))
            ->orderBy('date')
            ->get();

        return view('reports.index', [
            'startDate' => $startDate?->toDateString(),
            'endDate' => $endDate?->toDateString(),
            'daily' => $daily,
        ]);
    }

    /**
     * Resolve o intervalo de datas com presets.
     * @return array{0: Carbon, 1: Carbon, 2: string|null}
     */
    private function resolveDateRange(Request $request): array
    {
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        if ($start && $end) {
            return [Carbon::parse($start), Carbon::parse($end)];
        }

        // Padrão invisível: últimos 7 dias
        $today = Carbon::today();
        return [$today->copy()->subDays(6), $today->copy()];
    }
}
