@extends('layouts.app')

@section('title', 'Bem-vindo - Sistema de Vendas Lanchonete')

@section('content')
    <!-- Hero Section (Central, neutra, com bolhas cinzas) -->
    <section id="inicio"
        class="relative overflow-hidden rounded-3xl bg-gradient-to-b from-gray-50 via-white to-gray-50 border border-gray-200 shadow-lg">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-16 -right-10 w-64 h-64 bg-gray-200/60 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-20 -left-10 w-72 h-72 bg-gray-300/50 rounded-full blur-3xl"></div>
            <div
                class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-gray-100/70 rounded-full blur-3xl">
            </div>
        </div>

        <div class="relative z-10 px-6 py-16 sm:px-10 lg:px-16 lg:py-24 text-center max-w-3xl mx-auto">
            <span
                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700 border border-gray-200">
                <i class="fas fa-bolt mr-2"></i> Rápido, moderno e intuitivo
            </span>
            <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900">
                Simplifique suas vendas com estilo
            </h1>
            <p class="mt-4 text-lg text-gray-600 leading-relaxed">
                Gerencie pedidos, produtos e relatórios em um só lugar. Uma experiência fluida para sua equipe e
                seus clientes.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('simple.auth') }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-gray-900 text-white font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-lock mr-2"></i> Entrar no sistema
                </a>
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-xl border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-semibold shadow-sm hover:shadow transform hover:-translate-y-0.5 transition-all duration-300">
                    <i class="fas fa-chart-line mr-2"></i> Ver Dashboard
                </a>
            </div>

            <!-- Indicadores -->
            <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <div class="text-gray-900 text-2xl font-bold">Ágil</div>
                    <div class="text-gray-500 text-sm">Operação sem fricção</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <div class="text-gray-900 text-2xl font-bold">Clara</div>
                    <div class="text-gray-500 text-sm">Interface objetiva</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-4 shadow-sm">
                    <div class="text-gray-900 text-2xl font-bold">Escalável</div>
                    <div class="text-gray-500 text-sm">Relatórios e mais</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Destaques Section -->
    <section id="features" class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div
            class="group bg-white rounded-2xl border border-gray-100 p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gray-100 text-gray-700">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h3 class="mt-4 text-xl font-bold text-gray-900">Vendas ágeis</h3>
            <p class="mt-2 text-gray-600">Fluxo rápido para registrar pedidos e finalizar pagamentos sem complicação.</p>
            <a href="{{ route('sales.index') }}"
                class="mt-4 inline-flex items-center text-sm font-semibold text-gray-700 hover:text-gray-900">
                Acessar Vendas <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
            </a>
        </div>

        <div
            class="group bg-white rounded-2xl border border-gray-100 p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gray-100 text-gray-700">
                <i class="fas fa-box"></i>
            </div>
            <h3 class="mt-4 text-xl font-bold text-gray-900">Catálogo organizado</h3>
            <p class="mt-2 text-gray-600">Gerencie produtos, categorias e preços em poucos cliques.</p>
            <a href="{{ route('products.index') }}"
                class="mt-4 inline-flex items-center text-sm font-semibold text-gray-700 hover:text-gray-900">
                Ver Produtos <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
            </a>
        </div>

        <div
            class="group bg-white rounded-2xl border border-gray-100 p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-gray-100 text-gray-700">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3 class="mt-4 text-xl font-bold text-gray-900">Relatórios claros</h3>
            <p class="mt-2 text-gray-600">Acompanhe desempenho e metas para decisões rápidas e assertivas.</p>
            <a href="{{ route('reports.index') }}"
                class="mt-4 inline-flex items-center text-sm font-semibold text-gray-700 hover:text-gray-900">
                Abrir Relatórios <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
            </a>
        </div>
    </section>
@endsection
