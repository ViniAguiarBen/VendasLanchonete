@extends('layouts.app')

@section('title', 'Editar Produto - Sistema de Vendas')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Editar Produto</h1>
            <p class="text-lg text-gray-600">Atualize as informações do produto</p>
        </div>

        <!-- Formulário -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-gray-900 px-6 py-4">
                    <h3 class="text-white font-semibold text-lg">Editar Informações</h3>
                </div>

                <form action="{{ route('products.update', $product) }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nome do Produto -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-box mr-2 text-gray-500"></i>
                            Nome do Produto *
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror"
                            placeholder="Ex: X-Burger Especial" required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Descrição -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2 text-gray-500"></i>
                            Descrição
                        </label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all duration-200 @error('description') border-red-500 @enderror"
                            placeholder="Descreva os ingredientes ou características do produto...">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Categoria -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-tags mr-2 text-gray-500"></i>
                            Categoria *
                        </label>
                        <select name="category" id="category"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all duration-200 @error('category') border-red-500 @enderror"
                            required>
                            <option value="">Selecione uma categoria</option>
                            @foreach ($categories as $key => $category)
                                <option value="{{ $key }}"
                                    {{ old('category', $product->category) == $key ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preço -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-dollar-sign mr-2 text-gray-500"></i>
                            Preço *
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">R$</span>
                            <input type="text" name="price" id="price"
                                value="{{ old('price', $product->price) ?  number_format(old('price', $product->price), 2, ',', '.') : '' }}"
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all duration-200 @error('price') border-red-500 @enderror"
                                placeholder="0,00" required>
                            <input type="hidden" name="price_numeric" id="price_numeric"
                                value="{{ old('price', $product->price) }}">
                        </div>
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                            class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300 rounded">
                        <label for="is_active" class="ml-2 block text-sm text-gray-700">
                            <i class="fas fa-check-circle mr-2 text-green-500"></i>
                            Produto ativo
                        </label>
                    </div>

                    <!-- Informações Adicionais -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                            Informações do Produto
                        </h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">ID:</span>
                                <span class="ml-2 font-medium text-gray-900">#{{ $product->id }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Criado em:</span>
                                <span
                                    class="ml-2 font-medium text-gray-900">{{ $product->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Última atualização:</span>
                                <span
                                    class="ml-2 font-medium text-gray-900">{{ $product->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Status atual:</span>
                                <span
                                    class="ml-2 font-medium {{ $product->is_active ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $product->is_active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Botões -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('products.index') }}"
                            class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl shadow-sm hover:bg-gray-50 transition-all duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Voltar
                        </a>

                        <div class="flex space-x-3">
                            <a href="{{ route('products.show', $product) }}"
                                class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl shadow-sm hover:bg-gray-50 transition-all duration-200">
                                <i class="fas fa-eye mr-2"></i>
                                Visualizar
                            </a>

                            <button type="submit"
                                class="inline-flex items-center px-6 py-3 bg-gray-900 text-white font-medium rounded-xl shadow-lg hover:bg-gray-800 transform hover:scale-105 transition-all duration-300">
                                <i class="fas fa-save mr-2"></i>
                                Atualizar Produto
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Aviso -->
            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-yellow-800">Importante</h3>
                        <div class="mt-2 text-sm text-yellow-700">
                            <p>As alterações serão aplicadas imediatamente. Produtos já vendidos manterão as informações
                                originais para preservar o histórico de vendas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const priceInput = document.getElementById('price');
            const priceNumericInput = document.getElementById('price_numeric');

            // Função para aplicar máscara de preço
            function applyPriceMask(value) {
                // Remove tudo que não é número
                let numericValue = value.replace(/\D/g, '');

                // Se não há números, retorna vazio
                if (numericValue === '') {
                    return '';
                }

                // Converte para número e divide por 100 para ter 2 casas decimais
                let floatValue = parseInt(numericValue) / 100;

                // Formata o número com vírgula e ponto
                let formattedValue = floatValue.toLocaleString('pt-BR', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

                return formattedValue;
            }

            // Função para extrair valor numérico
            function extractNumericValue(value) {
                // Remove R$ e espaços, substitui vírgula por ponto
                let numericValue = value.replace(/R\$\s?/g, '').replace(/\./g, '').replace(',', '.');
                return parseFloat(numericValue) || 0;
            }

            // Aplicar máscara quando o usuário digita
            priceInput.addEventListener('input', function(e) {
                let cursorPosition = e.target.selectionStart;
                let oldValue = e.target.value;
                let newValue = applyPriceMask(e.target.value);

                e.target.value = newValue;

                // Ajustar posição do cursor
                if (newValue.length > oldValue.length) {
                    cursorPosition += newValue.length - oldValue.length;
                }
                e.target.setSelectionRange(cursorPosition, cursorPosition);

                // Atualizar campo hidden
                priceNumericInput.value = extractNumericValue(newValue);
            });

            // Aplicar máscara quando o campo perde o foco
            priceInput.addEventListener('blur', function() {
                let value = this.value;
                if (value && !value.includes('R$')) {
                    this.value = applyPriceMask(value);
                    priceNumericInput.value = extractNumericValue(this.value);
                }
            });

            // Aplicar máscara quando o campo ganha o foco
            priceInput.addEventListener('focus', function() {
                let value = this.value;
                if (value) {
                    // Selecionar todo o texto para facilitar a edição
                    this.select();
                }
            });
        });
    </script>
@endsection
