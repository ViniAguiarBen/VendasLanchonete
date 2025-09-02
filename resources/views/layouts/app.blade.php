<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Vendas - Lanchonete')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Font Awesome para ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 font-sans min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- Logo e Nome -->
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center space-x-3">
                        <div
                            class="bg-gray-900 p-3 rounded-full shadow-lg transform hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-hamburger text-2xl text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Lanchonete</h1>
                            <p class="text-gray-500 text-sm -mt-1">Sistema de Vendas</p>
                        </div>
                    </div>
                </div>

                <!-- Menu Principal -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}"
                        class="group relative px-6 py-3 font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 {{ request()->routeIs('dashboard') ? 'bg-gray-900 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-900 hover:text-white hover:shadow-lg' }}">
                        <i class="fas fa-chart-line mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                        Menu Principal
                    </a>

                    <a href="{{ route('sales.index') }}"
                        class="group relative px-6 py-3 font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 {{ request()->routeIs('sales.*') ? 'bg-gray-900 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-900 hover:text-white hover:shadow-lg' }}">
                        <i
                            class="fas fa-shopping-cart mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                        Vendas
                    </a>

                    <a href="{{ route('products.index') }}"
                        class="group relative px-6 py-3 font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 {{ request()->routeIs('products.*') ? 'bg-gray-900 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-900 hover:text-white hover:shadow-lg' }}">
                        <i class="fas fa-box mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                        Produtos
                    </a>

                    <a href="{{ route('reports.index') }}"
                        class="group relative px-6 py-3 font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 {{ request()->routeIs('reports.*') ? 'bg-gray-900 text-white shadow-lg' : 'text-gray-700 hover:bg-gray-900 hover:text-white hover:shadow-lg' }}">
                        <i class="fas fa-file-lines mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                        Relatórios
                    </a>

                    <!-- Botão de Logout -->
                    <form action="{{ route('simple.auth.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="group relative px-6 py-3 font-medium rounded-xl transition-all duration-300 transform hover:-translate-y-1 text-red-600 hover:bg-red-600 hover:text-white hover:shadow-lg">
                            <i
                                class="fas fa-sign-out-alt mr-2 group-hover:rotate-12 transition-transform duration-300"></i>
                            Sair
                        </button>
                    </form>
                </div>

                <!-- Menu Mobile -->
                <div class="lg:hidden flex items-center">
                    <button id="mobile-menu-button"
                        class="text-gray-700 hover:text-gray-900 transition-colors duration-300">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Menu Mobile Expandido -->
            <div id="mobile-menu" class="lg:hidden hidden pb-4 overflow-hidden">
                <div class="space-y-2">
                    <a href="{{ route('dashboard') }}"
                        class="block px-4 py-3 font-medium rounded-lg transition-all duration-300 transform hover:translate-x-2 {{ request()->routeIs('dashboard') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-chart-line mr-3"></i>Menu Principal
                    </a>
                    <a href="{{ route('sales.index') }}"
                        class="block px-4 py-3 font-medium rounded-lg transition-all duration-300 transform hover:translate-x-2 {{ request()->routeIs('sales.*') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-shopping-cart mr-3"></i>Vendas
                    </a>
                    <a href="{{ route('products.index') }}"
                        class="block px-4 py-3 font-medium rounded-lg transition-all duration-300 transform hover:translate-x-2 {{ request()->routeIs('products.*') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-box mr-3"></i>Produtos
                    </a>
                    <a href="{{ route('reports.index') }}"
                        class="block px-4 py-3 font-medium rounded-lg transition-all duration-300 transform hover:translate-x-2 {{ request()->routeIs('reports.*') ? 'bg-gray-900 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fas fa-file-lines mr-3"></i>Relatórios
                    </a>
                    <!-- Botão de Logout Mobile -->
                    <form action="{{ route('simple.auth.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-3 font-medium rounded-lg transition-all duration-300 transform hover:translate-x-2 text-red-600 hover:bg-red-50 hover:text-red-700">
                            <i class="fas fa-sign-out-alt mr-3"></i>Sair
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-3 text-xl text-green-600"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-lg shadow-sm">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3 text-xl text-red-600"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="flex justify-center items-center space-x-4 mb-4">
                    <i class="fas fa-hamburger text-2xl text-gray-400"></i>
                    <h3 class="text-xl font-bold">Lanchonete</h3>
                </div>
                <p class="text-gray-400 mb-4">Sistema de Vendas Profissional</p>
                <div class="flex justify-center space-x-6 text-gray-500">
                    <a href="#" class="hover:text-gray-300 transition-colors duration-300">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                    <a href="#" class="hover:text-gray-300 transition-colors duration-300">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="hover:text-gray-300 transition-colors duration-300">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </a>
                </div>
                <div class="border-t border-gray-800 mt-6 pt-6">
                    <p class="text-gray-400 text-sm">
                        &copy; {{ date('Y') }} Sistema de Vendas - Lanchonete. Todos os direitos reservados.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript para menu mobile com animações -->
    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            const icon = this.querySelector('i');

            if (mobileMenu.classList.contains('hidden')) {
                // Mostrar menu
                mobileMenu.classList.remove('hidden');
                mobileMenu.classList.add('animate-slide-down');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');

                // Adicionar animação para cada item do menu
                const menuItems = mobileMenu.querySelectorAll('a');
                menuItems.forEach((item, index) => {
                    item.style.opacity = '0';
                    item.style.transform = 'translateX(-20px)';

                    setTimeout(() => {
                        item.style.transition = 'all 0.3s ease';
                        item.style.opacity = '1';
                        item.style.transform = 'translateX(0)';
                    }, 100 + (index * 100));
                });
            } else {
                // Esconder menu com animação
                mobileMenu.classList.remove('animate-slide-down');
                mobileMenu.classList.add('animate-slide-up');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');

                // Animar cada item do menu para sair
                const menuItems = mobileMenu.querySelectorAll('a');
                menuItems.forEach((item, index) => {
                    setTimeout(() => {
                        item.style.transition = 'all 0.2s ease';
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(-20px)';
                    }, index * 50); // Mais rápido para sair
                });

                // Esconder o menu após a animação terminar
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                    mobileMenu.classList.remove('animate-slide-up');

                    // Resetar estilos dos itens
                    menuItems.forEach(item => {
                        item.style.opacity = '';
                        item.style.transform = '';
                    });
                }, 300); // Tempo da animação slide-up
            }
        });
    </script>
</body>

</html>
