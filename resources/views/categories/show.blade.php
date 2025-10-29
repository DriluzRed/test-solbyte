@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="space-y-8">
    <!-- Header de la categoría -->
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-2xl p-12 text-white relative overflow-hidden">
        <!-- Patrón decorativo de fondo -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(255,255,255,.1) 20px, rgba(255,255,255,.1) 40px);"></div>
        </div>
        
        <div class="relative z-10">
            <!-- Breadcrumb -->
            <nav class="text-sm mb-6">
                <a href="{{ route('home') }}" class="text-indigo-100 hover:text-white transition">Inicio</a>
                <span class="mx-2 text-indigo-200">/</span>
                <a href="{{ route('categories.index') }}" class="text-indigo-100 hover:text-white transition">Categorías</a>
                <span class="mx-2 text-indigo-200">/</span>
                <span class="text-white">{{ $category->name }}</span>
            </nav>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <div class="text-8xl">
                        @switch(strtolower($category->slug))
                            @case('accion') 💥 @break
                            @case('comedia') 😂 @break
                            @case('drama') 🎭 @break
                            @case('ciencia-ficcion') 🚀 @break
                            @case('terror') 👻 @break
                            @case('animacion') 🎨 @break
                            @case('documental') 📹 @break
                            @default 🎬
                        @endswitch
                    </div>
                    <div>
                        <h1 class="text-5xl font-bold mb-3">{{ $category->name }}</h1>
                        <p class="text-xl text-indigo-100 mb-4">{{ $category->description }}</p>
                        <div class="flex items-center space-x-4">
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm px-4 py-2 rounded-full">
                                <span class="font-semibold">{{ $elements->total() }}</span>
                                <span class="text-indigo-100 text-sm ml-1">{{ $elements->total() == 1 ? 'título' : 'títulos' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('elements.create', ['category' => $category->id]) }}" 
                           class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-indigo-50 transition shadow-lg">
                            ➕ Añadir Título
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Filtro y ordenamiento -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium text-gray-700">Ordenar por:</span>
                <select onchange="window.location.href=this.value" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="{{ route('categories.show', ['category' => $category, 'sort' => 'latest']) }}" 
                            {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>
                        Más recientes
                    </option>
                    <option value="{{ route('categories.show', ['category' => $category, 'sort' => 'oldest']) }}"
                            {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                        Más antiguos
                    </option>
                    <option value="{{ route('categories.show', ['category' => $category, 'sort' => 'rating']) }}"
                            {{ request('sort') == 'rating' ? 'selected' : '' }}>
                        Mejor valorados
                    </option>
                    <option value="{{ route('categories.show', ['category' => $category, 'sort' => 'title']) }}"
                            {{ request('sort') == 'title' ? 'selected' : '' }}>
                        Título (A-Z)
                    </option>
                </select>
            </div>

            <div class="text-sm text-gray-600">
                Mostrando 
                <span class="font-semibold text-gray-900">{{ $elements->firstItem() ?? 0 }}</span>
                -
                <span class="font-semibold text-gray-900">{{ $elements->lastItem() ?? 0 }}</span>
                de
                <span class="font-semibold text-gray-900">{{ $elements->total() }}</span>
                resultados
            </div>
        </div>
    </div>

    <!-- Grid de elementos -->
    @if($elements->isEmpty())
        <div class="bg-white rounded-xl shadow-lg p-16 text-center">
            <div class="text-6xl mb-4">📭</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No hay títulos en esta categoría</h3>
            <p class="text-gray-600 mb-6">Aún no se han añadido películas o series a {{ $category->name }}</p>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('elements.create', ['category' => $category->id]) }}" 
                       class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 font-medium">
                        Añadir el primer título
                    </a>
                @endif
            @endauth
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
                        
                        <!-- Rating badge -->
                        <div class="absolute top-3 right-3">
                            <div class="bg-black bg-opacity-80 backdrop-blur-sm text-white px-3 py-1 rounded-full flex items-center space-x-1">
                                <span class="text-yellow-400">⭐</span>
                                <span class="font-bold">{{ number_format($element->rating, 1) }}</span>
                            </div>
                        </div>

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