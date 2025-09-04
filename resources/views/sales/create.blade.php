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

                <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
                    <!-- Coluna Esquerda - Produtos -->
                    <div class="lg:col-span-3 space-y-6">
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
                                        <!-- Busca integrada no seletor de produto -->
                                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                            <div class="col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    <i class="fas fa-box mr-2 text-gray-500"></i>
                                                    Produto
                                                </label>
                                                <select name="items[0][product_id]" title="Digite para filtrar"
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
                                                <div
                                                    class="inline-flex items-stretch rounded-xl overflow-hidden border border-gray-300 h-14">
                                                    <button type="button"
                                                        class="qty-decrement px-4 text-gray-700 hover:bg-gray-50 h-full flex items-center justify-center">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="items[0][quantity]" min="1"
                                                        value="1" required
                                                        class="quantity-input w-12 text-center px-3 focus:outline-none focus:ring-0 border-0 h-full">
                                                    <button type="button"
                                                        class="qty-increment px-4 text-gray-700 hover:bg-gray-50 h-full flex items-center justify-center">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    <i class="fas fa-dollar-sign mr-2 text-gray-500"></i>
                                                    Preço Unit.
                                                </label>
                                                <input type="text"
                                                    class="unit-price block w-full h-14 px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-600"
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


                    </div>

                    <!-- Coluna Direita - Resumo -->
                    <div class="lg:col-span-2 space-y-6">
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

                                <!-- Pagamento, Status e Benefício -->
                                <div class="mt-6 space-y-6">
                                    <!-- Status da Venda -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-4">Status da Venda</label>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-1">
                                            <label
                                                class="flex items-center py-4 px-2 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200">
                                                <input type="radio" name="status" value="pago"
                                                    class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                                <div class="ml-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-900">Pago</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500">Pagamento recebido no ato</p>
                                                </div>
                                            </label>

                                            <label
                                                class="flex items-center py-4 px-2 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200">
                                                <input type="radio" name="status" value="devendo"
                                                    class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300"
                                                    checked>
                                                <div class="ml-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-exclamation-circle text-orange-600 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-900">Devendo</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500">Cliente fica com pendência</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <!-- Comunidade de Vida -->
                                    <div>
                                        <label
                                            class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200">
                                            <input type="checkbox" name="is_community_member" value="1"
                                                class="h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                            <span class="ml-3">
                                                <span class="text-sm font-medium text-gray-900">Cliente da Comunidade de
                                                    Vida</span>
                                                <p class="text-xs text-gray-500">Aplica 30% de desconto no total</p>
                                            </span>
                                        </label>
                                    </div>

                                    <!-- Forma de Pagamento -->
                                    <div id="paymentSection" class="collapsible">
                                        <label class="block text-sm font-medium text-gray-700 mb-4">Método de
                                            Pagamento</label>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-1">
                                            <label
                                                class="flex items-center py-4 px-2 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200 payment-option">
                                                <input type="radio" name="payment_method" value="dinheiro"
                                                    class="payment-method h-4 w-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                                                <div class="ml-3">
                                                    <div class="flex items-center">
                                                        <i class="fas fa-money-bill-wave text-green-600 mr-2"></i>
                                                        <span class="text-sm font-medium text-gray-900">Dinheiro</span>
                                                    </div>
                                                    <p class="text-xs text-gray-500">Pagamento em espécie</p>
                                                </div>
                                            </label>

                                            <label
                                                class="flex items-center py-4 px-2 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200 payment-option">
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
                                                class="flex items-center py-4 px-2 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-all duration-200 payment-option">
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

                                    <div id="cardTypeSection" class="collapsible">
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
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Choices.js (select com busca) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <style>
        /* Estilo do Choices para combinar com Tailwind */
        .choices {
            width: 100%;
            margin-bottom: 0;
        }

        .choices__inner {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            border: 1px solid #D1D5DB;
            border-radius: 0.75rem;
            background-color: #FFFFFF;
            min-height: 3.5rem;
            /* ~ h-14 para casar com outros campos */
        }

        .choices.is-focused .choices__inner,
        .choices.is-open .choices__inner {
            border-color: #111827;
            box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.1);
        }

        .choices[data-type*="select-one"] .choices__inner {
            padding-bottom: 0.75rem;
        }

        .choices__placeholder {
            color: #9CA3AF;
            opacity: 1;
        }

        .choices__list--single .choices__item {
            font-size: 0.875rem;
            color: #111827;
        }

        .choices__list--dropdown,
        .choices__list[aria-expanded] {
            border: 1px solid #D1D5DB;
            border-radius: 0.75rem;
            margin-top: 0.25rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .choices__list--dropdown .choices__input {
            margin: 0.5rem;
        }

        .choices__input {
            border: 1px solid #E5E7EB;
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            width: calc(100% - 1rem);
        }

        .choices__list--dropdown .choices__item--selectable,
        .choices__list[aria-expanded] .choices__item--selectable {
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
        }

        .choices__list--dropdown .choices__item--selectable.is-highlighted,
        .choices__list[aria-expanded] .choices__item--selectable.is-highlighted {
            background-color: #F3F4F6;
            color: #111827;
        }

        .choices[data-type*="select-one"]::after {
            border-color: #9CA3AF transparent transparent;
            right: 1rem;
        }

        /* Seções com animação de abertura/fechamento */
        .collapsible {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transform-origin: top;
            transform: scaleY(0.98);
            transition: max-height 250ms ease, opacity 250ms ease, transform 250ms ease;
        }

        .collapsible.open {
            max-height: 1000px;
            /* suficiente para o conteúdo */
            opacity: 1;
            transform: scaleY(1);
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const products = @json($products);
            let productIndex = 0;

            function populateProductSelect(selectElement) {
                if (!selectElement) return;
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

            function decorateWithChoices(selectElement) {
                if (!selectElement) return;
                // Limpeza de marcas herdadas de clones
                try {
                    selectElement.removeAttribute('data-choice');
                } catch (_) {}
                selectElement.classList.remove('choices__input');
                // Destruir instância anterior se existir
                if (selectElement._choicesInstance && typeof selectElement._choicesInstance.destroy ===
                    'function') {
                    try {
                        selectElement._choicesInstance.destroy();
                    } catch (_) {}
                    selectElement._choicesInstance = null;
                }
                const instance = new Choices(selectElement, {
                    searchEnabled: true,
                    shouldSort: false,
                    itemSelectText: '',
                    position: 'bottom',
                    allowHTML: false,
                    placeholder: true,
                    placeholderValue: 'Selecione um produto',
                    searchPlaceholderValue: 'Digite para filtrar...'
                });
                selectElement._choicesInstance = instance;
            }

            const initialSelect = document.querySelector('.product-select');
            if (initialSelect) {
                populateProductSelect(initialSelect);
                decorateWithChoices(initialSelect);
            }

            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('product-select')) {
                    const productItem = e.target.closest('.product-item');
                    const priceInput = productItem.querySelector('.unit-price');
                    const subtotalSpan = productItem.querySelector('.subtotal');

                    if (e.target.value) {
                        const selectedOption = e.target.options[e.target.selectedIndex];
                        const price = parseFloat(selectedOption.dataset.price);
                        priceInput.value = `R$ ${price.toFixed(2).replace('.', ',')}`;
                        updateSubtotal(productItem);
                    } else {
                        priceInput.value = '';
                        subtotalSpan.textContent = 'R$ 0,00';
                        updateTotals();
                    }
                }

                if (e.target.classList.contains('payment-method')) {
                    const cardTypeSection = document.getElementById('cardTypeSection');
                    if (e.target.value === 'cartao') {
                        cardTypeSection.classList.add('open');
                    } else {
                        cardTypeSection.classList.remove('open');
                        document.querySelectorAll('input[name="card_type"]').forEach(r => r.checked =
                        false);
                    }
                }

                if (e.target.name === 'status') {
                    const paymentSection = document.getElementById('paymentSection');
                    const cardTypeSection = document.getElementById('cardTypeSection');
                    const isPago = e.target.value === 'pago';
                    const paymentRadios = document.querySelectorAll('input.payment-method');

                    if (isPago) {
                        paymentSection.classList.add('open');
                        paymentRadios.forEach(r => r.required = true);
                    } else {
                        paymentSection.classList.remove('open');
                        paymentRadios.forEach(r => {
                            r.required = false;
                            r.checked = false;
                        });
                        cardTypeSection.classList.remove('open');
                        document.querySelectorAll('input[name="card_type"]').forEach(r => r.checked =
                        false);
                        document.querySelectorAll('.payment-option').forEach(option => {
                            option.classList.remove('border-green-500', 'bg-green-50');
                            option.classList.add('border-gray-200');
                        });
                    }
                }
            });

            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('quantity-input')) {
                    let value = parseInt(e.target.value, 10);
                    if (!Number.isFinite(value) || value < 1) value = 1;
                    e.target.value = value;
                    updateSubtotal(e.target.closest('.product-item'));
                }
            });

            document.addEventListener('blur', function(e) {
                if (e.target.classList.contains('quantity-input')) {
                    let value = parseInt(e.target.value, 10);
                    if (!Number.isFinite(value) || value < 1) value = 1;
                    e.target.value = value;
                    updateSubtotal(e.target.closest('.product-item'));
                }
            }, true);

            document.addEventListener('click', function(e) {
                if (e.target.closest('.qty-decrement')) {
                    const productItem = e.target.closest('.product-item');
                    const input = productItem.querySelector('.quantity-input');
                    const current = parseInt(input.value) || 1;
                    input.value = Math.max(1, current - 1);
                    updateSubtotal(productItem);
                }
                if (e.target.closest('.qty-increment')) {
                    const productItem = e.target.closest('.product-item');
                    const input = productItem.querySelector('.quantity-input');
                    const current = parseInt(input.value) || 1;
                    input.value = current + 1;
                    updateSubtotal(productItem);
                }
            });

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
                const isCommunityMember = document.querySelector('input[name="is_community_member"]')?.checked ??
                    false;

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

            document.getElementById('addProduct').addEventListener('click', function() {
                productIndex++;
                const productItem = document.querySelector('.product-item').cloneNode(true);

                productItem.querySelector('.quantity-input').value = '1';
                productItem.querySelector('.unit-price').value = '';
                productItem.querySelector('.subtotal').textContent = 'R$ 0,00';

                // Se clonou um select já decorado pelo Choices, desfazer wrapper e reconfigurar
                const clonedChoicesWrapper = productItem.querySelector('.choices');
                if (clonedChoicesWrapper) {
                    const innerSelect = clonedChoicesWrapper.querySelector('select.product-select');
                    if (innerSelect) {
                        clonedChoicesWrapper.parentNode.replaceChild(innerSelect, clonedChoicesWrapper);
                        innerSelect.removeAttribute('hidden');
                        innerSelect.removeAttribute('aria-hidden');
                        innerSelect.removeAttribute('tabindex');
                        innerSelect.removeAttribute('data-choice');
                        innerSelect.classList.remove('choices__input');
                        innerSelect.style.display = '';
                        // Garantir que não há referência antiga de instância
                        try {
                            delete innerSelect._choicesInstance;
                        } catch (_) {
                            innerSelect._choicesInstance = null;
                        }
                    }
                }

                const newSelect = productItem.querySelector('.product-select');
                newSelect.name = `items[${productIndex}][product_id]`;
                productItem.querySelector('.quantity-input').name = `items[${productIndex}][quantity]`;

                // Anexar ao DOM antes de inicializar Choices para garantir cálculo correto de tamanho
                const container = document.getElementById('productsContainer');
                container.appendChild(productItem);

                // Popular e decorar select após anexar
                populateProductSelect(newSelect);
                decorateWithChoices(newSelect);
            });

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-product')) {
                    const productItems = document.querySelectorAll('.product-item');
                    if (productItems.length > 1) {
                        e.target.closest('.product-item').remove();
                        updateTotals();
                    }
                }
            });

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

                const selectedStatus = document.querySelector('input[name="status"]:checked');
                const isPago = selectedStatus && selectedStatus.value === 'pago';
                if (isPago) {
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
                }
            });

            document.addEventListener('change', function(e) {
                if (e.target.name === 'is_community_member') {
                    updateTotals();
                }
            });
            // Estado inicial baseado no status padrão
            const initialStatus = document.querySelector('input[name="status"]:checked');
            const paymentSection = document.getElementById('paymentSection');
            const paymentRadios = document.querySelectorAll('input.payment-method');
            if (initialStatus && initialStatus.value === 'pago') {
                paymentSection.classList.add('open');
                paymentRadios.forEach(r => r.required = true);
            } else {
                paymentSection.classList.remove('open');
                paymentRadios.forEach(r => r.required = false);
            }
        });
    </script>
@endsection
