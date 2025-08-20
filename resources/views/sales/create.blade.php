@extends('layouts.app')

@section('title', 'Nova Venda - Sistema de Vendas')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-2xl font-semibold text-gray-900">Nova Venda</h1>
                <p class="mt-2 text-sm text-gray-700">Registre uma nova venda para a lanchonete</p>
            </div>
        </div>

        <div class="mt-8">
            <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
                @csrf

                <div class="space-y-6">
                    <!-- Seleção de Produtos -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Produtos</h3>

                        <div id="productsContainer">
                            <div class="product-item border rounded-lg p-4 mb-4">
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                                        <select name="items[0][category]"
                                            class="category-select block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                            <option value="">Selecione uma categoria</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Produto</label>
                                        <select name="items[0][product_id]"
                                            class="product-select block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                            required>
                                            <option value="">Selecione um produto</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantidade</label>
                                        <input type="number" name="items[0][quantity]" min="1" value="1"
                                            required
                                            class="quantity-input block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Preço Unit.</label>
                                        <input type="text"
                                            class="unit-price block w-full border-gray-300 rounded-md shadow-sm bg-gray-50 sm:text-sm"
                                            readonly>
                                    </div>
                                </div>

                                <div class="mt-3 flex justify-between items-center">
                                    <span class="text-sm text-gray-500">Subtotal: <span class="subtotal font-medium">R$
                                            0,00</span></span>
                                    <button type="button"
                                        class="remove-product text-red-600 hover:text-red-900 text-sm">Remover</button>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="addProduct"
                            class="mt-4 inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            + Adicionar Produto
                        </button>
                    </div>

                    <!-- Resumo da Venda -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Resumo da Venda</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total de Itens:</span>
                                <span id="totalItems" class="font-medium">0</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total da Venda:</span>
                                <span id="totalAmount" class="text-lg font-bold text-green-600">R$ 0,00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Forma de Pagamento -->
                    <div class="bg-white shadow rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Forma de Pagamento</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Método de Pagamento</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="payment_method" value="dinheiro"
                                            class="payment-method h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300"
                                            required>
                                        <span class="ml-2 text-sm text-gray-700">Dinheiro</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="payment_method" value="cartao"
                                            class="payment-method h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">Cartão</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="payment_method" value="pix"
                                            class="payment-method h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">PIX</span>
                                    </label>
                                </div>
                            </div>

                            <div id="cardTypeSection" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Cartão</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="card_type" value="credito"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">Crédito</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="card_type" value="debito"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <span class="ml-2 text-sm text-gray-700">Débito</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('sales.index') }}"
                            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Finalizar Venda
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const products = @json($products);
            let productIndex = 0;

            // Mapear produtos por categoria
            const productsByCategory = {};
            products.forEach(product => {
                if (!productsByCategory[product.category_id]) {
                    productsByCategory[product.category_id] = [];
                }
                productsByCategory[product.category_id].push(product);
            });

            // Atualizar produtos quando categoria for selecionada
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('category-select')) {
                    const productSelect = e.target.closest('.product-item').querySelector(
                    '.product-select');
                    const categoryId = e.target.value;

                    productSelect.innerHTML = '<option value="">Selecione um produto</option>';

                    if (categoryId && productsByCategory[categoryId]) {
                        productsByCategory[categoryId].forEach(product => {
                            const option = document.createElement('option');
                            option.value = product.id;
                            option.textContent = product.name;
                            option.dataset.price = product.price;
                            productSelect.appendChild(option);
                        });
                    }
                }

                if (e.target.classList.contains('product-select')) {
                    const productItem = e.target.closest('.product-item');
                    const priceInput = productItem.querySelector('.unit-price');
                    const quantityInput = productItem.querySelector('.quantity-input');
                    const subtotalSpan = productItem.querySelector('.subtotal');

                    if (e.target.value) {
                        const selectedOption = e.target.options[e.target.selectedIndex];
                        const price = parseFloat(selectedOption.dataset.price);
                        priceInput.value = `R$ ${price.toFixed(2).replace('.', ',')}`;
                        updateSubtotal(productItem);
                    } else {
                        priceInput.value = '';
                        subtotalSpan.textContent = 'R$ 0,00';
                    }
                }

                if (e.target.classList.contains('quantity-input')) {
                    updateSubtotal(e.target.closest('.product-item'));
                }

                if (e.target.classList.contains('payment-method')) {
                    const cardTypeSection = document.getElementById('cardTypeSection');
                    if (e.target.value === 'cartao') {
                        cardTypeSection.classList.remove('hidden');
                    } else {
                        cardTypeSection.classList.add('hidden');
                    }
                }
            });

            function updateSubtotal(productItem) {
                const priceInput = productItem.querySelector('.unit-price');
                const quantityInput = productItem.querySelector('.quantity-input');
                const subtotalSpan = productItem.querySelector('.subtotal');

                if (priceInput.value && quantityInput.value) {
                    const price = parseFloat(priceInput.value.replace('R$ ', '').replace(',', '.'));
                    const quantity = parseInt(quantityInput.value);
                    const subtotal = price * quantity;
                    subtotalSpan.textContent = `R$ ${subtotal.toFixed(2).replace('.', ',')}`;
                }

                updateTotals();
            }

            function updateTotals() {
                const productItems = document.querySelectorAll('.product-item');
                let totalItems = 0;
                let totalAmount = 0;

                productItems.forEach(item => {
                    const quantity = parseInt(item.querySelector('.quantity-input').value) || 0;
                    const subtotalText = item.querySelector('.subtotal').textContent;
                    const subtotal = parseFloat(subtotalText.replace('R$ ', '').replace(',', '.')) || 0;

                    totalItems += quantity;
                    totalAmount += subtotal;
                });

                document.getElementById('totalItems').textContent = totalItems;
                document.getElementById('totalAmount').textContent =
                    `R$ ${totalAmount.toFixed(2).replace('.', ',')}`;
            }

            // Adicionar produto
            document.getElementById('addProduct').addEventListener('click', function() {
                productIndex++;
                const productItem = document.querySelector('.product-item').cloneNode(true);

                // Limpar valores
                productItem.querySelector('.category-select').value = '';
                productItem.querySelector('.product-select').innerHTML =
                    '<option value="">Selecione um produto</option>';
                productItem.querySelector('.quantity-input').value = '1';
                productItem.querySelector('.unit-price').value = '';
                productItem.querySelector('.subtotal').textContent = 'R$ 0,00';

                // Atualizar names
                productItem.querySelector('.category-select').name = `items[${productIndex}][category]`;
                productItem.querySelector('.product-select').name = `items[${productIndex}][product_id]`;
                productItem.querySelector('.quantity-input').name = `items[${productIndex}][quantity]`;

                document.getElementById('productsContainer').appendChild(productItem);
            });

            // Remover produto
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-product')) {
                    const productItems = document.querySelectorAll('.product-item');
                    if (productItems.length > 1) {
                        e.target.closest('.product-item').remove();
                        updateTotals();
                    }
                }
            });

            // Validação do formulário
            document.getElementById('saleForm').addEventListener('submit', function(e) {
                const productItems = document.querySelectorAll('.product-item');
                let hasValidProducts = false;

                productItems.forEach(item => {
                    const productId = item.querySelector('.product-select').value;
                    if (productId) {
                        hasValidProducts = true;
                    }
                });

                if (!hasValidProducts) {
                    e.preventDefault();
                    alert('Adicione pelo menos um produto à venda.');
                    return;
                }

                const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
                if (!paymentMethod) {
                    e.preventDefault();
                    alert('Selecione uma forma de pagamento.');
                    return;
                }

                if (paymentMethod.value === 'cartao') {
                    const cardType = document.querySelector('input[name="card_type"]:checked');
                    if (!cardType) {
                        e.preventDefault();
                        alert('Selecione o tipo de cartão.');
                        return;
                    }
                }
            });
        });
    </script>
@endsection
