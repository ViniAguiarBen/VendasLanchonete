@extends('layouts.app')

@section('title', 'Produto - Sistema de Vendas')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-2xl font-semibold text-gray-900">{{ $product->name }}</h1>
                <p class="mt-2 text-sm text-gray-700">Detalhes do produto</p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none space-x-3">
                <a href="{{ route('products.edit', $product) }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Editar
                </a>
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Voltar
                </a>
            </div>
        </div>

        <div class="mt-8 space-y-6">
            <!-- Informações do Produto -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informações do Produto</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nome</dt>
                                <dd class="text-sm text-gray-900">{{ $product->name }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Categoria</dt>
                                <dd class="text-sm text-gray-900">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $product->category->name }}
                                    </span>
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="text-sm text-gray-900">
                                    <span
                                        class="inline-flex rounded-full px-2 text-xs font-semibold leading-5 
                                    @if ($product->is_active) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                        {{ $product->is_active ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Preço</dt>
                                <dd class="text-2xl font-bold text-green-600">R$
                                    {{ number_format($product->price, 2, ',', '.') }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Data de Criação</dt>
                                <dd class="text-sm text-gray-900">{{ $product->created_at->format('d/m/Y H:i') }}</dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Última Atualização</dt>
                                <dd class="text-sm text-gray-900">{{ $product->updated_at->format('d/m/Y H:i') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                @if ($product->description)
                    <div class="mt-6">
                        <dt class="text-sm font-medium text-gray-500">Descrição</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->description }}</dd>
                    </div>
                @endif
            </div>

            <!-- Estatísticas de Venda -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Estatísticas de Venda</h3>

                @if ($product->saleItems->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <dt class="text-sm font-medium text-gray-500">Total de Vendas</dt>
                            <dd class="text-2xl font-bold text-blue-600">{{ $product->saleItems->count() }}</dd>
                        </div>

                        <div class="text-center">
                            <dt class="text-sm font-medium text-gray-500">Quantidade Total</dt>
                            <dd class="text-2xl font-bold text-green-600">{{ $product->saleItems->sum('quantity') }}</dd>
                        </div>

                        <div class="text-center">
                            <dt class="text-sm font-medium text-gray-500">Receita Total</dt>
                            <dd class="text-2xl font-bold text-purple-600">R$
                                {{ number_format($product->saleItems->sum('subtotal'), 2, ',', '.') }}</dd>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <p class="text-gray-500">Este produto ainda não foi vendido.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
