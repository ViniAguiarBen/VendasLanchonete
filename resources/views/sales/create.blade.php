@extends('layouts.app')

@section('title', 'Nova Venda - Sistema de Vendas')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Nova Venda</h1>
            <p class="text-lg text-gray-600">Registre uma nova venda para a lanchonete</p>
        </div>

        <div class="max-w-6xl mx-auto">
            <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Coluna Esquerda - Produtos -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Seleção de Produtos -->
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                            <div class="bg-gray-900 px-6 py-4">
                                <h3 class="text-white font-semibold text-lg">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    Produtos da Venda
                                </h3>
                            </div>

                            <div class="p-6">
                                <div id="productsContainer">
                                    <div
                                        class="product-item border-2 border-dashed border-gray-200 rounded-xl p-6 mb-4 hover:border-gray-300 transition-colors duration-200">
                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                            <div class="col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    <i class="fas fa-box mr-2 text-gray-500"></i>
                                                    Produto
                                                </label>
                                                <select name="items[0][product_id]"
                                                    class="product-select block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all duration-200"
                                                    required>
                                                    <option value="">Selecione um produto</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    <i class="fas fa-hashtag mr-2 text-gray-500"></i>
                                                    Quantidade
                                                </label>
                                                <input type="number" name="items[0][quantity]" min="1"
                                                    value="1" required
                                                    class="quantity-input block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all duration-200">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    <i class="fas fa-dollar-sign mr-2 text-gray-500"></i>
                                                    Preço Unit.
                                                </label>
                                                <input type="text"
                                                    class="unit-price block w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-600"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="mt-4 flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                            <span class="text-sm text-gray-600">
                                                <i class="fas fa-calculator mr-2"></i>
                                                Subtotal: <span class="subtotal font-bold text-gray-900">R$ 0,00</span>
                                            </span>
                                            <button type="button"
                                                class="remove-product inline-flex items-center px-3 py-2 border border-red-300 text-red-700 text-sm font-medium rounded-lg hover:bg-red-50 transition-all duration-200">
                                                <i class="fas fa-trash mr-2"></i>
                                                Remover
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <button type="button" id="addProduct"
                                    class="w-full mt-4 inline-flex items-center justify-center px-6 py-3 border-2 border-dashed border-gray-300 text-gray-600 font-medium rounded-xl hover:border-gray-400 hover:text-gray-700 transition-all duration-200">
                                    <i class="fas fa-plus mr-2"></i>
                                    Adicionar Produto
                                </button>
                            </div>
                        </div>

                        <!-- Forma de Pagamento -->
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                            <div class="bg-gray-900 px-6 py-4">
                                <h3 class="text-white font-semibold text-lg">
                                    <i class="fas fa-credit-card mr-2"></i>
                                    Forma de Pagamento
                                </h3>
                            </div>

                            <div class="p-6">
                                <div class="space-y-6">
                                    <!-- Comunidade de Vida -->
                                    <div>
                                        <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200">
                                            <input type="checkbox" name="is_community_member" value="1" class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                            <span class="ml-3">
                                                <span class="text-sm font-medium text-gray-900">Cliente da Comunidade de Vida</span>
                                                <p class="text-xs text-gray-500">Aplica 30% de desconto no total</p>
                                            </span>
                                        </label>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-4">Método de
                                            Pagamento</label>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <label
                                                class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200 payment-option">
                                                <input type="radio" name="payment_method" value="dinheiro"
                                                    class="payment-method h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300"
                                                    required>
                                                <div class="ml-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-900">Dinheiro</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500">Pagamento em espécie</p>
                                                </div>
                                            </label>

                                            <label
                                                class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200 payment-option">
                                                <input type="radio" name="payment_method" value="cartao"
                                                    class="payment-method h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                                <div class="ml-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-credit-card text-blue-600 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-900">Cartão</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500">Crédito ou débito</p>
                                                </div>
                                            </label>

                                            <label
                                                class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200 payment-option">
                                                <input type="radio" name="payment_method" value="pix"
                                                    class="payment-method h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                                <div class="ml-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-bolt text-purple-600 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-900">PIX</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500">Transferência instantânea</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div id="cardTypeSection" class="hidden">
                                        <label class="block text-sm font-medium text-gray-700 mb-3">Tipo de Cartão</label>
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="card_type" value="credito"
                                                    class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                                <span class="ml-2 text-sm text-gray-700">Crédito</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="card_type" value="debito"
                                                    class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                                <span class="ml-2 text-sm text-gray-700">Débito</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Coluna Direita - Resumo -->
                    <div class="space-y-6">
                        <!-- Resumo da Venda -->
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 sticky top-24">
                            <div class="bg-gray-900 px-6 py-4">
                                <h3 class="text-white font-semibold text-lg">
                                    <i class="fas fa-receipt mr-2"></i>
                                    Resumo da Venda
                                </h3>
                            </div>

                            <div class="p-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                        <span class="text-gray-600">
                                            <i class="fas fa-shopping-cart mr-2"></i>
                                            Total de Itens:
                                        </span>
                                        <span id="totalItems" class="font-bold text-gray-900 text-lg">0</span>
                                    </div>

                                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                                        <span class="text-gray-600">
                                            <i class="fas fa-box mr-2"></i>
                                            Produtos:
                                        </span>
                                        <span id="totalProducts" class="font-medium text-gray-900">0</span>
                                    </div>

                                    <div class="flex justify-between items-center py-4">
                                        <span class="text-lg font-medium text-gray-900">
                                            <i class="fas fa-dollar-sign mr-2"></i>
                                            Total da Venda:
                                        </span>
                                        <span id="totalAmount" class="text-2xl font-bold text-green-600">R$ 0,00</span>
                                    </div>
                                </div>

                                <!-- Botões de Ação -->
                                <div class="mt-6 space-y-3">
                                    <button type="submit"
                                        class="w-full inline-flex items-center justify-center px-6 py-3 bg-green-600 text-white font-medium rounded-xl shadow-lg hover:bg-green-700 transform hover:scale-105 transition-all duration-300">
                                        <i class="fas fa-check mr-2"></i>
                                        Finalizar Venda
                                    </button>

                                    <a href="{{ route('sales.index') }}"
                                        class="w-full inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl shadow-sm hover:bg-gray-50 transition-all duration-200">
                                        <i class="fas fa-times mr-2"></i>
                                        Cancelar
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Dicas -->
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-lightbulb text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-blue-800">Dicas para uma boa venda</h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <ul class="list-disc list-inside space-y-1">
                                            <li>Verifique os produtos selecionados</li>
                                            <li>Confirme a forma de pagamento</li>
                                            <li>Revise o total antes de finalizar</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                if (!productsByCategory[product.category]) {
                    productsByCategory[product.category] = [];
                }
                productsByCategory[product.category].push(product);
            });

            // Popular produtos no select inicial
            function populateProductSelect(selectElement) {
                selectElement.innerHTML = '<option value="">Selecione um produto</option>';
                products.forEach(product => {
                    const option = document.createElement('option');
                    option.value = product.id;
                    option.textContent =
                        `${product.name} - ${product.category} - R$ ${parseFloat(product.price).toFixed(2).replace('.', ',')}`;
                    option.dataset.price = product.price;
                    selectElement.appendChild(option);
                });
            }

            // Popular o select inicial
            const initialSelect = document.querySelector('.product-select');
            if (initialSelect) {
                populateProductSelect(initialSelect);
            }

            // Atualizar produtos quando categoria for selecionada
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('category-select')) {
                    const productSelect = e.target.closest('.product-item').querySelector(
                    '.product-select');
                    const category = e.target.value;

                    productSelect.innerHTML = '<option value="">Selecione um produto</option>';

                    if (category && productsByCategory[category]) {
                        productsByCategory[category].forEach(product => {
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

                if (e.target.classList.contains('payment-method')) {
                    const cardTypeSection = document.getElementById('cardTypeSection');
                    if (e.target.value === 'cartao') {
                        cardTypeSection.classList.remove('hidden');
                    } else {
                        cardTypeSection.classList.add('hidden');
                    }
                }
            });

            // Atualizar preços em tempo real enquanto digita a quantidade
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('quantity-input')) {
                    updateSubtotal(e.target.closest('.product-item'));
                }
            });

            // Estilizar opções de pagamento selecionadas
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('payment-method')) {
                    document.querySelectorAll('.payment-option').forEach(option => {
                        option.classList.remove('border-green-500', 'bg-green-50');
                        option.classList.add('border-gray-200');
                    });

                    if (e.target.checked) {
                        const selectedOption = e.target.closest('.payment-option');
                        selectedOption.classList.remove('border-gray-200');
                        selectedOption.classList.add('border-green-500', 'bg-green-50');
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
                let totalProducts = 0;
                const isCommunityMember = document.querySelector('input[name="is_community_member"]')?.checked ?? false;

                productItems.forEach(item => {
                    const quantity = parseInt(item.querySelector('.quantity-input').value) || 0;
                    const subtotalText = item.querySelector('.subtotal').textContent;
                    const subtotal = parseFloat(subtotalText.replace('R$ ', '').replace(',', '.')) || 0;

                    if (quantity > 0) totalProducts++;
                    totalItems += quantity;
                    totalAmount += subtotal;
                });

                if (isCommunityMember) {
                    totalAmount = totalAmount * 0.7;
                }

                document.getElementById('totalItems').textContent = totalItems;
                document.getElementById('totalProducts').textContent = totalProducts;
                document.getElementById('totalAmount').textContent =
                    `R$ ${totalAmount.toFixed(2).replace('.', ',')}`;
            }

            // Adicionar produto
            document.getElementById('addProduct').addEventListener('click', function() {
                productIndex++;
                const productItem = document.querySelector('.product-item').cloneNode(true);

                // Limpar valores
                productItem.querySelector('.quantity-input').value = '1';
                productItem.querySelector('.unit-price').value = '';
                productItem.querySelector('.subtotal').textContent = 'R$ 0,00';

                // Atualizar names
                productItem.querySelector('.product-select').name = `items[${productIndex}][product_id]`;
                productItem.querySelector('.quantity-input').name = `items[${productIndex}][quantity]`;

                // Popular o select com produtos
                const newProductSelect = productItem.querySelector('.product-select');
                populateProductSelect(newProductSelect);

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

            // Atualizar total quando marcar/desmarcar Comunidade de Vida
            document.addEventListener('change', function(e) {
                if (e.target.name === 'is_community_member') {
                    updateTotals();
                }
            });
        });
    </script>
@endsection
