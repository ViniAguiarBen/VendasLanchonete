@extends('layouts.app')

@section('title', 'Venda #' . $sale->id . ' - Sistema de Vendas')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Venda #{{ $sale->id }}</h1>
            <p class="text-lg text-gray-600">Detalhes completos da venda realizada</p>
        </div>

        <div class="max-w-6xl mx-auto">
            <!-- Informações Principais -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 mb-8">
                <div class="bg-gray-900 px-6 py-4">
                    <h3 class="text-white font-semibold text-lg">
                        <i class="fas fa-receipt mr-2"></i>
                        Informações da Venda
                    </h3>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Coluna 1: Dados Básicos -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-calendar text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Data e Hora</div>
                                    <div class="font-medium text-gray-900">{{ $sale->sale_date->format('d/m/Y') }}</div>
                                    <div class="text-sm text-gray-600">{{ $sale->sale_date->format('H:i:s') }}</div>
                                </div>
                            </div>

                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-green-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Atendente</div>
                                    <div class="font-medium text-gray-900">{{ $sale->user->name }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Coluna 2: Pagamento e Status -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-credit-card text-purple-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Forma de Pagamento</div>
                                    @if ($sale->payment_method)
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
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
                                    @else
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800 border border-orange-200">
                                            <i class="fas fa-exclamation-circle mr-2"></i>
                                            Devendo (sem pagamento no ato)
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-flag text-orange-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Status</div>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    @if ($sale->status === 'pago') bg-emerald-100 text-emerald-800 border border-emerald-200 @else bg-orange-100 text-orange-800 border border-orange-200 @endif">
                                        <i
                                            class="fas fa-@if ($sale->status === 'pago') check-circle @else exclamation-circle @endif mr-2"></i>
                                        {{ ucfirst($sale->status) }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-box text-orange-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm text-gray-500">Quantidade de Itens</div>
                                    <div class="font-medium text-gray-900">{{ $sale->saleItems->sum('quantity') }} unidades
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Coluna 3: Total -->
                        <div class="space-y-4">
                            <div
                                class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-4 border border-green-200">
                                <div class="text-center space-y-2">
                                    <div class="text-sm text-gray-600">Total da Venda</div>
                                    <div class="text-3xl font-bold text-green-600">R$
                                        {{ number_format($sale->total_amount, 2, ',', '.') }}</div>
                                    @if ($sale->is_community_member)
                                        <div
                                            class="text-xs text-emerald-800 bg-emerald-100 inline-flex items-center px-2 py-1 rounded border border-emerald-200">
                                            <i class="fas fa-users mr-1"></i> Desconto Comunidade de Vida aplicado (30%)
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Itens da Venda -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 mb-8">
                <div class="bg-gray-900 px-6 py-4">
                    <h3 class="text-white font-semibold text-lg">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Itens da Venda
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Produto
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Categoria
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantidade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Preço Unit.
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($sale->saleItems as $item)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                                                    <i class="fas fa-box text-white"></i>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}
                                                </div>
                                                @if ($item->product->description)
                                                    <div class="text-sm text-gray-500 truncate max-w-xs">
                                                        {{ $item->product->description }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                            {{ $item->product->category ?? 'Sem categoria' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-center">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->quantity }}</div>
                                            <div class="text-xs text-gray-500">unidades</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">R$
                                            {{ number_format($item->unit_price, 2, ',', '.') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">R$
                                            {{ number_format($item->subtotal, 2, ',', '.') }}</div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Estatísticas da Venda -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-blue-600"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total de Itens</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $sale->saleItems->sum('quantity') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-box text-green-600"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Produtos Diferentes</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $sale->saleItems->count() }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-dollar-sign text-purple-600"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Ticket Médio</dt>
                                <dd class="text-lg font-medium text-gray-900">R$
                                    {{ number_format($sale->total_amount / $sale->saleItems->sum('quantity'), 2, ',', '.') }}
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-clock text-orange-600"></i>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Horário</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $sale->sale_date->format('H:i') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumo Final -->
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl shadow-lg border border-green-200 p-8">
                <div class="text-center">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Resumo da Venda</h3>
                    <div class="text-4xl font-bold text-green-600 mb-4">R$
                        {{ number_format($sale->total_amount, 2, ',', '.') }}</div>
                    @if ($sale->is_community_member)
                        <div class="text-sm text-emerald-800">
                            Valor com 30% de desconto para Comunidade de Vida
                        </div>
                    @endif
                    <div class="text-gray-600">
                        <p class="mb-2">{{ $sale->saleItems->sum('quantity') }} itens vendidos</p>
                        <p>{{ $sale->saleItems->count() }} produtos diferentes</p>
                    </div>
                </div>
            </div>

            <!-- Botões de Ação -->
            <div class="mt-8 flex items-center justify-center space-x-4">
                <a href="{{ route('sales.index') }}"
                    class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl shadow-sm hover:bg-gray-50 transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Voltar à Lista
                </a>

                <a href="{{ route('sales.create') }}"
                    class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-medium rounded-xl shadow-lg hover:bg-green-700 transform hover:scale-105 transition-all duration-300">
                    <i class="fas fa-plus mr-2"></i>
                    Nova Venda
                </a>

                @if ($sale->status === 'devendo')
                    <div class="inline-flex flex-col items-stretch">
                        <button type="button" data-target="#payFormShow"
                            class="toggle-pay-show inline-flex items-center px-6 py-3 border border-emerald-300 text-emerald-700 font-medium rounded-xl shadow-sm hover:bg-emerald-50 transition-all duration-200">
                            <i class="fas fa-cash-register mr-2"></i>
                            Pagar
                        </button>
                        <form id="payFormShow" action="{{ route('sales.pay', $sale) }}" method="POST"
                            class="mt-3 pay-collapsible">
                            @csrf
                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                                <div class="text-xs text-gray-600 mb-2">Selecione o método de pagamento</div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                                    <label
                                        class="flex items-center p-2 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-gray-300">
                                        <input type="radio" name="payment_method" value="dinheiro"
                                            class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                        <span class="ml-2 text-sm">Dinheiro</span>
                                    </label>
                                    <label
                                        class="flex items-center p-2 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-gray-300">
                                        <input type="radio" name="payment_method" value="cartao"
                                            class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                        <span class="ml-2 text-sm">Cartão</span>
                                    </label>
                                    <label
                                        class="flex items-center p-2 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-gray-300">
                                        <input type="radio" name="payment_method" value="pix"
                                            class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                        <span class="ml-2 text-sm">PIX</span>
                                    </label>
                                </div>
                                <div class="mt-3 pay-card-type collapsible">
                                    <div class="text-xs text-gray-600 mb-2">Tipo de Cartão</div>
                                    <div class="flex space-x-4">
                                        <label class="flex items-center">
                                            <input type="radio" name="card_type" value="credito"
                                                class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                            <span class="ml-2 text-sm">Crédito</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="card_type" value="debito"
                                                class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                            <span class="ml-2 text-sm">Débito</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mt-3 flex justify-end">
                                    <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700">
                                        <i class="fas fa-check mr-2"></i> Confirmar Pagamento
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif

                <form action="{{ route('sales.destroy', $sale) }}" method="POST"
                    onsubmit="return confirm('Tem certeza que deseja excluir esta venda? Esta ação é irreversível.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 bg-red-600 text-white font-medium rounded-xl shadow-lg hover:bg-red-700 transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-trash mr-2"></i>
                        Excluir Venda
                    </button>
                </form>
            </div>
        </div>
    </div>
    <style>
        .pay-collapsible {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 250ms ease, opacity 250ms ease;
        }

        .pay-collapsible.open {
            max-height: 420px;
            opacity: 1;
        }

        .pay-card-type {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 250ms ease, opacity 250ms ease;
        }

        .pay-card-type.open {
            max-height: 120px;
            opacity: 1;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toggle = document.querySelector('.toggle-pay-show');
            if (toggle) {
                toggle.addEventListener('click', function() {
                    var target = document.querySelector(this.getAttribute('data-target'));
                    if (!target) return;
                    target.classList.toggle('open');
                });
            }
            var form = document.getElementById('payFormShow');
            if (form) {
                form.addEventListener('change', function(e) {
                    if (e.target && e.target.name === 'payment_method') {
                        var cardType = form.querySelector('.pay-card-type');
                        if (!cardType) return;
                        if (e.target.value === 'cartao') {
                            cardType.classList.add('open');
                        } else {
                            cardType.classList.remove('open');
                            form.querySelectorAll('input[name="card_type"]').forEach(function(r) {
                                r.checked = false;
                            });
                        }
                    }
                });
                form.addEventListener('submit', function(e) {
                    var method = form.querySelector('input[name="payment_method"]:checked');
                    if (!method) {
                        e.preventDefault();
                        alert('Selecione um método de pagamento.');
                        return;
                    }
                    if (method.value === 'cartao') {
                        var card = form.querySelector('input[name="card_type"]:checked');
                        if (!card) {
                            e.preventDefault();
                            alert('Selecione o tipo de cartão.');
                        }
                    }
                });
            }
        });
    </script>
@endsection
