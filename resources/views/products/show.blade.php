@extends('layouts.app')

@section('title', $product->name . ' - Sistema de Vendas')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
        <p class="text-lg text-gray-600">Detalhes do produto</p>
    </div>

    <div class="max-w-4xl mx-auto">
        <!-- Informações Principais -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 mb-8">
            <div class="bg-gray-900 px-6 py-4">
                <h3 class="text-white font-semibold text-lg">Informações do Produto</h3>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Coluna Esquerda -->
                    <div class="space-y-6">
                        <!-- Nome -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">
                                <i class="fas fa-box mr-2"></i>
                                Nome do Produto
                            </label>
                            <p class="text-lg font-semibold text-gray-900">{{ $product->name }}</p>
                        </div>

                        <!-- Categoria -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">
                                <i class="fas fa-tags mr-2"></i>
                                Categoria
                            </label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                {{ $product->category ?? 'Sem categoria' }}
                            </span>
                        </div>

                        <!-- Preço -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">
                                <i class="fas fa-dollar-sign mr-2"></i>
                                Preço
                            </label>
                            <p class="text-3xl font-bold text-gray-900">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">
                                <i class="fas fa-toggle-on mr-2"></i>
                                Status
                            </label>
                            @if($product->is_active)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 border border-green-200">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    Ativo
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 border border-red-200">
                                    <i class="fas fa-times-circle mr-2"></i>
                                    Inativo
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Coluna Direita -->
                    <div class="space-y-6">
                        <!-- Descrição -->
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">
                                <i class="fas fa-align-left mr-2"></i>
                                Descrição
                            </label>
                            @if($product->description)
                                <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                            @else
                                <p class="text-gray-400 italic">Nenhuma descrição fornecida</p>
                            @endif
                        </div>

                        <!-- Estatísticas -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-chart-bar mr-2 text-blue-500"></i>
                                Estatísticas
                            </h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-gray-900">{{ $product->saleItems->count() }}</div>
                                    <div class="text-xs text-gray-500">Vendas</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-gray-900">{{ $product->saleItems->sum('quantity') }}</div>
                                    <div class="text-xs text-gray-500">Unidades</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informações Técnicas -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 mb-8">
            <div class="bg-gray-900 px-6 py-4">
                <h3 class="text-white font-semibold text-lg">Informações Técnicas</h3>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-hashtag text-blue-600"></i>
                        </div>
                        <div class="text-sm text-gray-500">ID do Produto</div>
                        <div class="text-lg font-semibold text-gray-900">#{{ $product->id }}</div>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-calendar-plus text-green-600"></i>
                        </div>
                        <div class="text-sm text-gray-500">Criado em</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $product->created_at->format('d/m/Y') }}</div>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-edit text-purple-600"></i>
                        </div>
                        <div class="text-sm text-gray-500">Última atualização</div>
                        <div class="text-lg font-semibold text-gray-900">{{ $product->updated_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Histórico de Vendas (se houver) -->
        @if($product->saleItems->count() > 0)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 mb-8">
                <div class="bg-gray-900 px-6 py-4">
                    <h3 class="text-white font-semibold text-lg">Histórico de Vendas</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Venda
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Data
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
                            @foreach($product->saleItems->take(10) as $item)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('sales.show', $item->sale) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                            #{{ $item->sale->id }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->sale->sale_date->format('d/m/Y H:i') }}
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
                
                @if($product->saleItems->count() > 10)
                    <div class="px-6 py-4 bg-gray-50 text-center text-sm text-gray-500">
                        Mostrando as 10 vendas mais recentes de {{ $product->saleItems->count() }} total
                    </div>
                @endif
            </div>
        @endif

        <!-- Botões de Ação -->
        <div class="flex items-center justify-center space-x-4">
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl shadow-sm hover:bg-gray-50 transition-all duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Voltar à Lista
            </a>
            
            <a href="{{ route('products.edit', $product) }}" 
               class="inline-flex items-center px-6 py-3 bg-gray-900 text-white font-medium rounded-xl shadow-lg hover:bg-gray-800 transform hover:scale-105 transition-all duration-300">
                <i class="fas fa-edit mr-2"></i>
                Editar Produto
            </a>
        </div>
    </div>
</div>
@endsection
