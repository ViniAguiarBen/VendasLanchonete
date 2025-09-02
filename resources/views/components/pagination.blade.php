@props(['paginator'])

@if ($paginator->hasPages())
    @php
        // Garante que $elements exista quando o componente é incluído diretamente
        $window = \Illuminate\Pagination\UrlWindow::make($paginator);
        $elements = array_filter([
            $window['first'],
            is_array($window['slider']) ? '...' : null,
            $window['slider'],
            is_array($window['last']) ? '...' : null,
            $window['last'],
        ]);
    @endphp
    <nav role="navigation" aria-label="Paginação" class="flex items-center justify-between">
        <div class="flex-1 flex items-center justify-between">
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between w-full">
                <div class="text-sm text-gray-600">
                    {!! __('Mostrando') !!}
                    <span class="font-semibold">{{ $paginator->firstItem() }}</span>
                    {!! __('até') !!}
                    <span class="font-semibold">{{ $paginator->lastItem() }}</span>
                    {!! __('de') !!}
                    <span class="font-semibold">{{ $paginator->total() }}</span>
                    {!! __('resultados') !!}
                </div>

                <div>
                    <span class="relative z-0 inline-flex shadow-sm rounded-md">
                        {{-- Previous Page Link --}}
                        @if ($paginator->onFirstPage())
                            <span
                                class="relative inline-flex items-center px-3 py-2 rounded-l-md border border-gray-200 bg-gray-50 text-sm font-medium text-gray-400 cursor-not-allowed">
                                <i class="fas fa-chevron-left mr-2"></i> Anterior
                            </span>
                        @else
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                                class="relative inline-flex items-center px-3 py-2 rounded-l-md border border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-chevron-left mr-2"></i> Anterior
                            </a>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($elements as $element)
                            {{-- "Three Dots" Separator --}}
                            @if (is_string($element))
                                <span
                                    class="relative inline-flex items-center px-3 py-2 border-t border-b border-gray-200 bg-white text-sm font-medium text-gray-700">{{ $element }}</span>
                            @endif

                            {{-- Array Of Links --}}
                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    @if ($page == $paginator->currentPage())
                                        <span
                                            class="relative inline-flex items-center px-3 py-2 border-t border-b border-gray-200 bg-gray-900 text-white text-sm font-medium">{{ $page }}</span>
                                    @else
                                        <a href="{{ $url }}"
                                            class="relative inline-flex items-center px-3 py-2 border-t border-b border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">{{ $page }}</a>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                                class="relative inline-flex items-center px-3 py-2 rounded-r-md border border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Próxima <i class="fas fa-chevron-right ml-2"></i>
                            </a>
                        @else
                            <span
                                class="relative inline-flex items-center px-3 py-2 rounded-r-md border border-gray-200 bg-gray-50 text-sm font-medium text-gray-400 cursor-not-allowed">
                                Próxima <i class="fas fa-chevron-right ml-2"></i>
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </nav>
@endif
