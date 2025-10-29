@extends('layouts.app')

@section('title', 'Elementos')

@section('content')
<div class="space-y-6">
    <!-- Encabezado -->
    <div class="flex justify-between items-center">
        <div>
            <nav class="text-sm text-gray-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Inicio</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">Elementos</span>
            </nav>
            <h1 class="text-4xl font-bold text-gray-900">
                @if(request('category'))
                    @php
                        $selectedCategory = $categories->firstWhere('id', request('category'));
                    @endphp
                    {{ $selectedCategory ? $selectedCategory->name : 'Elementos' }}
                @elseif(request('search'))
                    Resultados: "{{ request('search') }}"
                @else
                    Todos los Elementos
                @endif
            </h1>
        </div>
        
        <div class="flex space-x-2">
            <a href="{{ route('elements.export', request()->query()) }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm font-medium flex items-center space-x-2 shadow-md">
                <span>📥</span>
                <span>Exportar CSV</span>
            </a>
            
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('elements.create') }}" 
                       class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 rounded-lg hover:from-indigo-700 hover:to-purple-700 text-sm font-medium flex items-center space-x-2 shadow-md">
                        <span>➕</span>
                        <span>Nuevo Elemento</span>
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <form method="GET" action="{{ route('elements.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <!-- Búsqueda -->
                <div class="md:col-span-4">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">
                        🔍 Buscar
                    </label>
                    <input type="text" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Título, director..."
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Categoría -->
                <div class="md:col-span-3">
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                        🏷️ Categoría
                    </label>
                    <select id="category" 
                            name="category"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Todas</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->elements_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Ordenar -->
                <div class="md:col-span-3">
                    <label for="sort" class="block text-sm font-medium text-gray-700 mb-2">
                        🔄 Ordenar por
                    </label>
                    <select id="sort" 
                            name="sort"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Más recientes</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Más antiguos</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Mejor valorados</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Título (A-Z)</option>
                        <option value="year" {{ request('sort') == 'year' ? 'selected' : '' }}>Año</option>
                    </select>
                </div>

                <!-- Botones -->
                <div class="md:col-span-2 flex items-end space-x-2">
                    <button type="submit" 
                            class="flex-1 bg-indigo-600 text-white px-4 py-2.5 rounded-lg hover:bg-indigo-700 font-medium transition">
                        Buscar
                    </button>
                    <a href="{{ route('elements.index') }}" 
                       class="px-4 py-2.5 border-2 border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 font-medium transition">
                        🔄
                    </a>
                </div>
            </div>
        </form>

        <!-- Filtros activos -->
        @if(request('search') || request('category'))
            <div class="mt-4 pt-4 border-t flex items-center space-x-2 flex-wrap gap-2">
                <span class="text-sm font-medium text-gray-700">Filtros activos:</span>
                @if(request('search'))
                    <span class="inline-flex items-center space-x-1 bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                        <span>Búsqueda: "{{ request('search') }}"</span>
                        <a href="{{ route('elements.index', array_diff_key(request()->query(), ['search' => ''])) }}" 
                           class="text-indigo-600 hover:text-indigo-800 ml-1">×</a>
                    </span>
                @endif
                @if(request('category'))
                    <span class="inline-flex items-center space-x-1 bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">
                        <span>Categoría: {{ $categories->firstWhere('id', request('category'))->name ?? 'Desconocida' }}</span>
                        <a href="{{ route('elements.index', array_diff_key(request()->query(), ['category' => ''])) }}" 
                           class="text-purple-600 hover:text-purple-800 ml-1">×</a>
                    </span>
                @endif
            </div>
        @endif
    </div>

    <!-- Contador de resultados -->
    <div class="flex justify-between items-center text-sm text-gray-600">
        <div>
            Mostrando 
            <span class="font-semibold text-gray-900">{{ $elements->firstItem() ?? 0 }}</span>
            -
            <span class="font-semibold text-gray-900">{{ $elements->lastItem() ?? 0 }}</span>
            de
            <span class="font-semibold text-gray-900">{{ $elements->total() }}</span>
            resultados
        </div>
    </div>

    <!-- Grid de elementos -->
    @if($elements->isEmpty())
        <div class="bg-white rounded-xl shadow-lg p-16 text-center">
            <div class="text-6xl mb-4">🔍</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No se encontraron elementos</h3>
            <p class="text-gray-600 mb-6">Intenta ajustar tus filtros de búsqueda</p>
            <a href="{{ route('elements.index') }}" 
               class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 font-medium">
                Ver todos los elementos
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($elements as $element)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                    <!-- Imagen -->
                    <div class="relative group">
                        <a href="{{ route('elements.show', $element) }}">
                            @if($element->image)
                                <img src="{{ asset('storage/' . $element->image) }}" 
                                     alt="{{ $element->title }}"
                                     class="w-full h-72 object-cover">
                            @else
                                <div class="w-full h-72 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                    <span class="text-7xl">🎬</span>
                                </div>
                            @endif
                        </a>
                        
                        <!-- Badges -->
                        <div class="absolute top-3 left-3">
                            <span class="inline-block px-3 py-1 text-xs font-bold text-white bg-black bg-opacity-70 rounded-full backdrop-blur-sm">
                                {{ $element->category->name }}
                            </span>
                        </div>

                        <div class="absolute top-3 right-3">
                            <div class="bg-black bg-opacity-80 backdrop-blur-sm text-white px-3 py-1 rounded-full flex items-center space-x-1">
                                <span class="text-yellow-400">⭐</span>
                                <span class="font-bold">{{ number_format($element->rating, 1) }}</span>
                            </div>
                        </div>

                        @if($element->images->isNotEmpty())
                            <div class="absolute bottom-3 right-3">
                                <span class="inline-block px-2 py-1 text-xs font-bold text-white bg-black bg-opacity-70 rounded-full backdrop-blur-sm">
                                    🖼️ {{ $element->images->count() }}
                                </span>
                            </div>
                        @endif

                        <!-- Hover overlay -->
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 transition-all duration-300 flex items-center justify-center">
                            <a href="{{ route('elements.show', $element) }}" 
                               class="opacity-0 group-hover:opacity-100 bg-white text-indigo-600 px-6 py-2 rounded-lg font-semibold transform scale-90 group-hover:scale-100 transition-all duration-300">
                                Ver detalles
                            </a>
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 min-h-[3.5rem]">
                            <a href="{{ route('elements.show', $element) }}" class="hover:text-indigo-600 transition">
                                {{ $element->title }}
                            </a>
                        </h3>

                        <div class="space-y-2 mb-4 text-sm text-gray-600">
                            <p class="flex items-center">
                                <span class="mr-2">🎬</span>
                                <span class="truncate">{{ $element->director }}</span>
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="flex items-center text-gray-500">
                                    <span class="mr-2">📅</span>
                                    {{ $element->release_year }}
                                </span>
                                <span class="flex items-center text-gray-500">
                                    <span class="mr-2">⏱️</span>
                                    {{ $element->duration }} min
                                </span>
                            </div>
                        </div>

                        <p class="text-sm text-gray-600 line-clamp-3 mb-4">
                            {{ $element->description }}
                        </p>

                        <div class="flex space-x-2">
                            <a href="{{ route('elements.show', $element) }}" 
                               class="flex-1 text-center bg-indigo-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                                Ver más
                            </a>
                            
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('elements.edit', $element) }}" 
                                       class="bg-yellow-500 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-yellow-600 transition">
                                        ✏️
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginación -->
        <div class="mt-8">
            {{ $elements->links() }}
        </div>
    @endif
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection