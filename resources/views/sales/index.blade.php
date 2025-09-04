@extends('layouts.app')

@section('title', 'Vendas - Sistema de Vendas')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Vendas</h1>
            <p class="text-lg text-gray-600">Histórico de todas as vendas realizadas</p>
        </div>

        @if (!empty($start) && !empty($end))
            <div class="mb-6">
                <div
                    class="flex flex-col sm:flex-row items-start sm:items-center justify-between bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
                    <div class="mb-2 sm:mb-0">
                        <span
                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                            <i class="fas fa-filter mr-2"></i>
                            Filtrando por período:
                            <span class="ml-2 font-semibold">{{ \Carbon\Carbon::parse($start)->format('d/m/Y') }}</span>
                            <span class="mx-1">até</span>
                            <span class="font-semibold">{{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}</span>
                        </span>
                    </div>
                    <a href="{{ route('sales.index') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md text-yellow-900 bg-yellow-100 hover:bg-yellow-200 border border-yellow-200 transition">
                        <i class="fas fa-times mr-2"></i> Limpar filtro
                    </a>
                </div>
            </div>
        @endif

        <!-- Botão Nova Venda -->
        <div class="mb-6 text-center">
            <a href="{{ route('sales.create') }}"
                class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-medium rounded-xl shadow-lg hover:bg-green-700 transform hover:scale-105 transition-all duration-300">
                <i class="fas fa-plus mr-2"></i>
                Nova Venda
            </a>
        </div>

        <!-- Estatísticas Rápidas -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-4 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total de Vendas</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $sales->total() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Receita Total</dt>
                            <dd class="text-lg font-medium text-gray-900">R$
                                {{ number_format($sales->sum('total_amount'), 2, ',', '.') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-box text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Produtos Vendidos</dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ $sales->sum(function ($sale) {return $sale->saleItems->sum('quantity');}) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-day text-orange-600"></i>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Hoje</dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ $sales->where('sale_date', '>=', \Carbon\Carbon::today())->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de Vendas -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div class="bg-gray-900 px-6 py-4">
                <h3 class="text-white font-semibold text-lg">Histórico de Vendas</h3>
            </div>

            @if ($sales->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Venda
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Data/Hora
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Atendente
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Produtos
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pagamento
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Ações
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($sales as $sale)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center">
                                                    <i class="fas fa-receipt text-white"></i>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">#{{ $sale->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $sale->sale_date->format('d/m/Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ $sale->sale_date->format('H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $sale->user->name }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="space-y-1">
                                            @foreach ($sale->saleItems->take(3) as $item)
                                                <div class="text-sm text-gray-600">
                                                    <span class="font-medium">{{ $item->quantity }}x</span>
                                                    {{ $item->product->name }}
                                                </div>
                                            @endforeach
                                            @if ($sale->saleItems->count() > 3)
                                                <div class="text-xs text-gray-400">
                                                    +{{ $sale->saleItems->count() - 3 }} mais...
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($sale->payment_method)
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold 
                                            @if ($sale->payment_method === 'dinheiro') bg-green-100 text-green-800 border border-green-200
                                            @elseif($sale->payment_method === 'cartao') bg-blue-100 text-blue-800 border border-blue-200
                                            @else bg-purple-100 text-purple-800 border border-purple-200 @endif">
                                                {{ ucfirst($sale->payment_method) }}
                                                @if ($sale->payment_method === 'cartao' && $sale->card_type)
                                                    ({{ ucfirst($sale->card_type) }})
                                                @endif
                                            </span>
                                        @elseif($sale->status === 'pago')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <i class="fas fa-check-circle mr-2"></i> Pago
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800 border border-orange-200">
                                                <i class="fas fa-exclamation-circle mr-2"></i> Devendo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                            @if ($sale->status === 'pago') bg-emerald-100 text-emerald-800 border border-emerald-200 @else bg-orange-100 text-orange-800 border border-orange-200 @endif">
                                            <i
                                                class="fas fa-@if ($sale->status === 'pago') check-circle @else exclamation-circle @endif mr-2"></i>
                                            {{ ucfirst($sale->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2">
                                            @if ($sale->is_community_member)
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    <i class="fas fa-users mr-1"></i> Comunidade (30% off)
                                                </span>
                                            @endif
                                            <div class="text-lg font-bold text-gray-900">R$
                                                {{ number_format($sale->total_amount, 2, ',', '.') }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        @if ($sale->status === 'devendo')
                                            <button type="button"
                                                class="open-pay-modal inline-flex items-center px-3 py-2 border border-emerald-300 text-emerald-700 text-sm font-medium rounded-lg hover:bg-emerald-50 transition-all duration-200"
                                                data-action="{{ route('sales.pay', $sale) }}">
                                                <i class="fas fa-cash-register mr-2"></i>
                                                Pagar
                                            </button>
                                        @else
                                            <a href="{{ route('sales.show', $sale) }}"
                                                class="inline-flex items-center px-3 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-all duration-200">
                                                <i class="fas fa-eye mr-2"></i>
                                                Ver
                                            </a>
                                        @endif
                                        <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Tem certeza que deseja excluir esta venda? Esta ação é irreversível.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-2 ml-2 border border-red-300 text-red-700 text-sm font-medium rounded-lg hover:bg-red-50 transition-all duration-200">
                                                <i class="fas fa-trash mr-2"></i>
                                                Excluir
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                        <i class="fas fa-shopping-cart text-4xl"></i>
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhuma venda encontrada</h3>
                    <p class="mt-1 text-sm text-gray-500">Comece registrando sua primeira venda.</p>
                    <div class="mt-6">
                        <a href="{{ route('sales.create') }}"
                            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                            <i class="fas fa-plus mr-2"></i>
                            Nova Venda
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Paginação -->
        @if ($sales->hasPages())
            <div class="mt-8 flex justify-center">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 px-4 py-3">
                    @include('components.pagination', ['paginator' => $sales])
                </div>
            </div>
        @endif
    </div>

    <!-- Modal de Pagamento -->
    <div id="payModal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
        <div class="absolute inset-0 bg-black/50 opacity-0 transition-opacity duration-300 ease-out modal-backdrop"></div>
        <div class="min-h-screen flex items-end sm:items-center justify-center p-4">
            <div
                class="bg-white w-full sm:max-w-lg rounded-2xl shadow-2xl transform translate-y-8 sm:translate-y-0 scale-95 opacity-0 transition-all duration-300 ease-out modal-panel">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-cash-register mr-2"></i> Confirmar
                        Pagamento</h3>
                    <button type="button" class="close-pay-modal text-gray-500 hover:text-gray-700"><i
                            class="fas fa-times"></i></button>
                </div>
                <form id="payModalForm" method="POST" action="#">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    <div class="px-6 py-5">
                        <p class="text-sm text-gray-600 mb-3">Selecione o método de pagamento:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <label
                                class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300">
                                <input type="radio" name="payment_method" value="dinheiro"
                                    class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                <span class="ml-2 text-sm">Dinheiro</span>
                            </label>
                            <label
                                class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300">
                                <input type="radio" name="payment_method" value="cartao"
                                    class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                <span class="ml-2 text-sm">Cartão</span>
                            </label>
                            <label
                                class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300">
                                <input type="radio" name="payment_method" value="pix"
                                    class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                <span class="ml-2 text-sm">PIX</span>
                            </label>
                        </div>
                        <div id="modalCardType"
                            class="mt-4 max-h-0 opacity-0 overflow-hidden transition-all duration-300 ease-out">
                            <p class="text-sm text-gray-600 mb-2">Tipo de Cartão:</p>
                            <div class="flex space-x-6">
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
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-end space-x-3">
                        <button type="button"
                            class="close-pay-modal inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">Cancelar</button>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700"><i
                                class="fas fa-check mr-2"></i>Confirmar</button>
                    </div>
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

        #payModal.active .modal-backdrop {
            opacity: 1;
        }

        #payModal.active .modal-panel {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-pay').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var target = document.querySelector(this.getAttribute('data-target'));
                    if (!target) return;
                    target.classList.toggle('open');
                });
            });

            document.querySelectorAll('form[id^="payForm-"]').forEach(function(form) {
                form.addEventListener('change', function(e) {
                    if (e.target && e.target.name === 'payment_method') {
                        var cardType = this.querySelector('.pay-card-type');
                        if (!cardType) return;
                        if (e.target.value === 'cartao') {
                            cardType.classList.add('open');
                        } else {
                            cardType.classList.remove('open');
                            this.querySelectorAll('input[name="card_type"]').forEach(function(r) {
                                r.checked = false;
                            });
                        }
                    }
                });

                form.addEventListener('submit', function(e) {
                    var method = this.querySelector('input[name="payment_method"]:checked');
                    if (!method) {
                        e.preventDefault();
                        alert('Selecione um método de pagamento.');
                        return;
                    }
                    if (method.value === 'cartao') {
                        var card = this.querySelector('input[name="card_type"]:checked');
                        if (!card) {
                            e.preventDefault();
                            alert('Selecione o tipo de cartão.');
                        }
                    }
                });
            });

            var modal = document.getElementById('payModal');
            var form = document.getElementById('payModalForm');
            var cardType = document.getElementById('modalCardType');

            function openModal(actionUrl) {
                form.setAttribute('action', actionUrl);
                form.reset();
                cardType.style.maxHeight = '0px';
                cardType.style.opacity = '0';
                modal.classList.remove('hidden');
                // start animation on next frame
                requestAnimationFrame(function() {
                    modal.classList.add('active');
                });
            }

            function closeModal() {
                modal.classList.remove('active');
                // wait for transition to finish then hide
                setTimeout(function() {
                    modal.classList.add('hidden');
                }, 250);
            }

            document.querySelectorAll('.open-pay-modal').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    openModal(this.getAttribute('data-action'));
                });
            });
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.querySelectorAll('.close-pay-modal').forEach(function(btn) {
                btn.addEventListener('click', closeModal);
            });

            form.addEventListener('change', function(e) {
                if (e.target && e.target.name === 'payment_method') {
                    if (e.target.value === 'cartao') {
                        cardType.style.maxHeight = '200px';
                        cardType.style.opacity = '1';
                    } else {
                        cardType.style.maxHeight = '0px';
                        cardType.style.opacity = '0';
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
        });
    </script>
@endsection
