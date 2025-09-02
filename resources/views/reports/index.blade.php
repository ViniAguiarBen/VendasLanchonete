@extends('layouts.app')

@section('title', 'Relatórios')

@section('content')
    <div class="space-y-8">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-900">Relatórios de Vendas</h2>
        </div>

        <!-- Filtros -->
        <div class="bg-white shadow rounded-xl p-6 border border-gray-200">
            <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Data inicial</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $startDate) }}"
                        class="w-full h-12 px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-lg shadow-sm focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Data final</label>
                    <input type="date" name="end_date" value="{{ old('end_date', $endDate) }}"
                        class="w-full h-12 px-4 py-3 text-gray-900 bg-white border-2 border-gray-300 rounded-lg shadow-sm focus:border-gray-900 focus:ring-2 focus:ring-gray-900/20">
                </div>
                <div class="flex items-end gap-3">
                    <button type="submit"
                        class="h-12 px-6 bg-gray-900 text-white rounded-lg shadow hover:bg-gray-800 transition">Aplicar</button>
                    <a href="{{ route('reports.index') }}"
                        class="h-12 px-6 flex items-center justify-center bg-gray-100 text-gray-800 rounded-lg border hover:bg-gray-200 transition">Limpar</a>
                </div>
            </form>
        </div>

        <!-- (Resumo e quebras removidos) -->

        <!-- Vendas por dia -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow">
            <h3 class="font-semibold mb-4">Vendas por dia</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium text-gray-700">Data</th>
                            <th class="px-4 py-2 text-right font-medium text-gray-700">Vendas</th>
                            <th class="px-4 py-2 text-right font-medium text-gray-700">Faturamento</th>
                            <th class="px-2 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($daily as $row)
                            @php
                                $d = \Carbon\Carbon::parse($row->date);
                                $qs = http_build_query([
                                    'start_date' => $d->toDateString(),
                                    'end_date' => $d->toDateString(),
                                ]);
                                $url = route('sales.index') . '?' . $qs;
                            @endphp
                            <tr class="hover:bg-gray-100 cursor-pointer transition group"
                                onclick="window.location='{{ $url }}'">
                                <td class="px-4 py-2">{{ $d->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 text-right">{{ $row->num_sales }}</td>
                                <td class="px-4 py-2 text-right">R$
                                    {{ number_format((float) $row->total_amount, 2, ',', '.') }}</td>
                                <td class="px-2 py-2 text-right">
                                    <i class="fas fa-chevron-right text-gray-300 group-hover:text-gray-500 transition"></i>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Nenhum dado para o período.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <!-- (Top produtos e por usuário removidos) -->
    </div>
@endsection
