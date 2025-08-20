@extends('layouts.app')

@section('title', 'Detalhes da Venda - Sistema de Vendas')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-2xl font-semibold text-gray-900">Venda #{{ $sale->id }}</h1>
                <p class="mt-2 text-sm text-gray-700">Detalhes completos da venda realizada</p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <a href="{{ route('sales.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Voltar
                </a>
            </div>
        </div>

        <div class="mt-8 space-y-6">
            <!-- Informações da Venda -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informações da Venda</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Data e Hora</dt>
                                <dd class="text-sm text-gray-900">{{ $sale->sale_date->format('d/m/Y H:i:s') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Atendente</dt>
                                <dd class="text-sm text-gray-900">{{ $sale->user->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Forma de Pagamento</dt>
                                <dd class="text-sm text-gray-900">
                                    <span
                                        class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 
                                    @if ($sale->payment_method === 'dinheiro') bg-green-100 text-green-800
                                    @elseif($sale->payment_method === 'cartao') bg-blue-100 text-blue-800
                                    @else bg-purple-100 text-purple-800 @endif">
                                        {{ ucfirst($sale->payment_method) }}
                                        @if ($sale->payment_method === 'cartao' && $sale->card_type)
                                            ({{ ucfirst($sale->card_type) }})
                                        @endif
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total da Venda</dt>
                                <dd class="text-2xl font-bold text-green-600">R$
                                    {{ number_format($sale->total_amount, 2, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Quantidade de Itens</dt>
                                <dd class="text-sm text-gray-900">{{ $sale->saleItems->sum('quantity') }} unidades</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Itens da Venda -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Itens da Venda</h3>

                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Produto</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Categoria</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantidade</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Preço Unit.</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($sale->saleItems as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                        @if ($item->product->description)
                                            <div class="text-sm text-gray-500">{{ $item->product->description }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $item->product->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        R$ {{ number_format($item->unit_price, 2, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        R$ {{ number_format($item->subtotal, 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Resumo -->
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-medium text-gray-900">Total da Venda</span>
                    <span class="text-3xl font-bold text-green-600">R$
                        {{ number_format($sale->total_amount, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
