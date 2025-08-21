@extends('layouts.app')

@section('title', 'Dashboard - Sistema de Vendas')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <!-- Header do Dashboard -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard</h1>
            <p class="text-lg text-gray-600">Visão geral das vendas e desempenho da lanchonete</p>
        </div>

        <!-- Resumo de Vendas -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-8">
            <!-- Vendas Hoje -->
            <div
                class="group relative bg-white rounded-2xl shadow-lg overflow-hidden transform hover:scale-105 transition-all duration-300 border border-gray-100">
                <div class="absolute inset-0 bg-gradient-to-r from-blue-50 to-transparent"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Vendas Hoje</p>
                            <p class="text-3xl font-bold text-gray-900">R$ {{ number_format($dailySales, 2, ',', '.') }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-dollar-sign text-2xl text-blue-600"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-gray-500">
                        <i class="fas fa-chart-line mr-2"></i>
                        <span class="text-sm">Atualizado agora</span>
                    </div>
                </div>
            </div>

            <!-- Vendas da Semana -->
            <div
                class="group relative bg-white rounded-2xl shadow-lg overflow-hidden transform hover:scale-105 transition-all duration-300 border border-gray-100">
                <div class="absolute inset-0 bg-gradient-to-r from-green-50 to-transparent"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Vendas da Semana</p>
                            <p class="text-3xl font-bold text-gray-900">R$ {{ number_format($weeklySales, 2, ',', '.') }}
                            </p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-calendar-week text-2xl text-green-600"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-gray-500">
                        <i class="fas fa-chart-area mr-2"></i>
                        <span class="text-sm">Últimos 7 dias</span>
                    </div>
                </div>
            </div>

            <!-- Vendas do Mês -->
            <div
                class="group relative bg-white rounded-2xl shadow-lg overflow-hidden transform hover:scale-105 transition-all duration-300 border border-gray-100">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-50 to-transparent"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Vendas do Mês</p>
                            <p class="text-3xl font-bold text-gray-900">R$ {{ number_format($monthlySales, 2, ',', '.') }}
                            </p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-calendar-alt text-2xl text-purple-600"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-gray-500">
                        <i class="fas fa-chart-bar mr-2"></i>
                        <span class="text-sm">Mês atual</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formas de Pagamento -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Formas de Pagamento</h2>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <!-- Dinheiro -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition-all duration-300 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-money-bill-wave text-2xl text-green-600"></i>
                        </div>
                        <span class="text-gray-400 font-bold text-lg">$</span>
                    </div>
                    <h3 class="text-gray-800 font-semibold text-lg mb-2">Dinheiro</h3>
                    <p class="text-gray-900 text-3xl font-bold">R$
                        {{ number_format($paymentMethods->get('dinheiro')->total ?? 0, 2, ',', '.') }}</p>
                </div>

                <!-- Cartão -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition-all duration-300 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-credit-card text-2xl text-blue-600"></i>
                        </div>
                        <span class="text-gray-400 font-bold text-lg">💳</span>
                    </div>
                    <h3 class="text-gray-800 font-semibold text-lg mb-2">Cartão</h3>
                    <p class="text-gray-900 text-3xl font-bold">R$
                        {{ number_format($paymentMethods->get('cartao')->total ?? 0, 2, ',', '.') }}</p>
                </div>

                <!-- PIX -->
                <div
                    class="bg-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition-all duration-300 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-purple-100 p-3 rounded-full">
                            <i class="fas fa-bolt text-2xl text-purple-600"></i>
                        </div>
                        <span class="text-gray-400 font-bold text-lg">⚡</span>
                    </div>
                    <h3 class="text-gray-800 font-semibold text-lg mb-2">PIX</h3>
                    <p class="text-gray-900 text-3xl font-bold">R$
                        {{ number_format($paymentMethods->get('pix')->total ?? 0, 2, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- Produtos Mais Vendidos -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">🏆 Produtos Mais Vendidos (Mês)</h2>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-gray-900 px-6 py-4">
                    <h3 class="text-white font-semibold text-lg">Ranking de Produtos</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($topProducts as $index => $product)
                        <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        @if ($index === 0)
                                            <div
                                                class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center shadow-sm border border-yellow-200">
                                                <i class="fas fa-crown text-yellow-600 text-lg"></i>
                                            </div>
                                        @elseif($index === 1)
                                            <div
                                                class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center shadow-sm border border-gray-200">
                                                <i class="fas fa-medal text-gray-600 text-lg"></i>
                                            </div>
                                        @elseif($index === 2)
                                            <div
                                                class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center shadow-sm border border-orange-200">
                                                <i class="fas fa-award text-orange-600 text-lg"></i>
                                            </div>
                                        @else
                                            <div
                                                class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center shadow-sm border border-blue-200">
                                                <span class="text-blue-600 font-bold text-sm">{{ $index + 1 }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-lg font-semibold text-gray-800">{{ $product->name }}</div>
                                        <div class="text-sm text-gray-500">Categoria:
                                            {{ $product->category->name ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-gray-900">{{ $product->total_quantity }}</div>
                                    <div class="text-sm text-gray-500">unidades</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Receita por Categoria -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">📊 Receita por Categoria (Mês)</h2>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-gray-900 px-6 py-4">
                    <h3 class="text-white font-semibold text-lg">Análise por Categoria</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($revenueByCategory as $category)
                        <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200">
                                        <i class="fas fa-tag text-gray-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-lg font-semibold text-gray-800">{{ $category->name }}</div>
                                        <div class="text-sm text-gray-500">Categoria</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-gray-900">R$
                                        {{ number_format($category->total_revenue, 2, ',', '.') }}</div>
                                    <div class="text-sm text-gray-500">receita total</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Vendas Recentes -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">🕒 Vendas Recentes</h2>
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-gray-900 px-6 py-4">
                    <h3 class="text-white font-semibold text-lg">Últimas Transações</h3>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($recentSales as $sale)
                        <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-200">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center space-x-3">
                                            <div
                                                class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200">
                                                <i class="fas fa-receipt text-gray-600"></i>
                                            </div>
                                            <div>
                                                <p class="text-lg font-semibold text-gray-800">Venda #{{ $sale->id }}
                                                </p>
                                                <p class="text-sm text-gray-500">
                                                    {{ $sale->sale_date->format('d/m/Y H:i') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <span
                                                class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                                @if ($sale->payment_method === 'dinheiro') bg-green-100 text-green-800 border border-green-200
                                                @elseif($sale->payment_method === 'cartao') bg-blue-100 text-blue-800 border border-blue-200
                                                @else bg-purple-100 text-purple-800 border border-purple-200 @endif">
                                                <i
                                                    class="fas fa-@if ($sale->payment_method === 'dinheiro') money-bill-wave @elseif($sale->payment_method === 'cartao') credit-card @else bolt @endif mr-2"></i>
                                                {{ ucfirst($sale->payment_method) }}
                                                @if ($sale->payment_method === 'cartao' && $sale->card_type)
                                                    ({{ ucfirst($sale->card_type) }})
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-sm text-gray-600">
                                        <span class="font-medium text-gray-800">{{ $sale->user->name }}</span> -
                                        @foreach ($sale->saleItems as $item)
                                            <span
                                                class="bg-gray-100 px-2 py-1 rounded-full text-xs border border-gray-200">{{ $item->quantity }}x
                                                {{ $item->product->name }}</span>
                                            @if (!$loop->last)
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                                <div class="ml-6 text-right">
                                    <div class="text-2xl font-bold text-gray-900">R$
                                        {{ number_format($sale->total_amount, 2, ',', '.') }}</div>
                                    <div class="text-sm text-gray-500">total</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
