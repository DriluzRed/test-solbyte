@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Explora Nuestras Categorías</h1>
        <p class="text-xl text-gray-600">Descubre películas y series organizadas por género</p>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-lg p-8 text-white">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-4xl font-bold">{{ $categories->count() }}</div>
                <div class="text-indigo-100 text-sm mt-1">Categorías</div>
            </div>
            <div>
                <div class="text-4xl font-bold">{{ $categories->sum('elements_count') }}</div>
                <div class="text-indigo-100 text-sm mt-1">Títulos Total</div>
            </div>
            <div>
                @php
                    $avgRating = \App\Models\Element::avg('rating');
                @endphp
                <div class="text-4xl font-bold">{{ number_format($avgRating, 1) }}</div>
                <div class="text-indigo-100 text-sm mt-1">Rating Promedio</div>
            </div>
            <div>
                @php
                    $topCategory = $categories->sortByDesc('elements_count')->first();
                @endphp
                <div class="text-4xl font-bold">{{ $topCategory ? $topCategory->elements_count : 0 }}</div>
                <div class="text-indigo-100 text-sm mt-1">Más Popular</div>
            </div>
        </div>
    </div>

    <!-- Categorías Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($categories as $category)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <!-- Header de categoría con gradiente -->
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-8 text-white text-center relative overflow-hidden">
                    <!-- Patrón decorativo de fondo -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255,255,255,.1) 10px, rgba(255,255,255,.1) 20px);"></div>
                    </div>
                    
                    <div class="relative z-10">
                        <div class="text-6xl mb-4">
                            @switch(strtolower($category->slug))
                                @case('accion')
                                    💥
                                    @break
                                @case('comedia')
                                    😂
                                    @break
                                @case('drama')
                                    🎭
                                    @break
                                @case('ciencia-ficcion')
                                    🚀
                                    @break
                                @case('terror')
                                    👻
                                    @break
                                @case('animacion')
                                    🎨
                                    @break
                                @case('documental')
                                    📹
                                    @break
                                @default
                                    🎬
                            @endswitch
                        </div>
                        <h2 class="text-3xl font-bold mb-2">{{ $category->name }}</h2>
                        <div class="bg-white bg-opacity-20 inline-block px-4 py-1 rounded-full text-sm backdrop-blur-sm">
                            {{ $category->elements_count }} {{ $category->elements_count == 1 ? 'título' : 'títulos' }}
                        </div>
                    </div>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <div class="absolute top-3 right-3 flex space-x-2 z-20">
                                <a href="{{ route('categories.edit', $category) }}" 
                                   class="bg-yellow-500 text-white p-2 rounded-lg hover:bg-yellow-600 transition shadow-lg"
                                   title="Editar categoría">
                                    ✏️
                                </a>
                                @if($category->elements_count == 0)
                                    <form method="POST" 
                                          action="{{ route('categories.destroy', $category) }}" 
                                          onsubmit="return confirm('⚠️ ¿Eliminar la categoría {{ $category->name }}?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-500 text-white p-2 rounded-lg hover:bg-red-600 transition shadow-lg"
                                                title="Eliminar categoría">
                                            🗑️
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endauth
                </div>

                <!-- Contenido -->
                <div class="p-6">
                    <p class="text-gray-600 mb-6 min-h-[3rem]">{{ $category->description }}</p>
                    @if($category->recent_elements && $category->recent_elements->isNotEmpty())
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <span class="mr-2">🎬</span>
                                Títulos Destacados
                            </h4>
                            <div class="space-y-2">
                                @foreach($category->recent_elements as $element)
                                    <a href="{{ route('elements.show', $element) }}" 
                                       class="flex items-center space-x-3 p-3 rounded-lg hover:bg-indigo-50 transition group">
                                        @if($element->image)
                                            <img src="{{ asset('storage/' . $element->image) }}" 
                                                 alt="{{ $element->title }}"
                                                 class="w-16 h-16 object-cover rounded shadow-md group-hover:shadow-lg transition">
                                        @else
                                            <div class="w-16 h-16 bg-gradient-to-br from-indigo-100 to-purple-100 rounded flex items-center justify-center shadow-md group-hover:shadow-lg transition">
                                                <span class="text-2xl">🎬</span>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate group-hover:text-indigo-600">
                                                {{ $element->title }}
                                            </p>
                                            <div class="flex items-center space-x-2 text-xs text-gray-500 mt-1">
                                                <span>{{ $element->release_year }}</span>
                                                <span>•</span>
                                                <span class="flex items-center">
                                                    <span class="text-yellow-500 mr-1">⭐</span>
                                                    {{ number_format($element->rating, 1) }}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <span class="text-4xl mb-2 block">📭</span>
                            <p class="text-sm">No hay títulos aún</p>
                        </div>
                    @endif

                    <a href="{{ route('categories.show', $category->slug) }}" 
                       class="block w-full text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-md hover:shadow-lg">
                        Ver todos los títulos
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Distribución de elementos por categoría -->
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
            <span class="mr-3">📊</span>
            Distribución por Categoría
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
            @php
                $total = $categories->sum('elements_count');
            @endphp
            @foreach($categories as $category)
                @php
                    $percentage = $total > 0 ? round(($category->elements_count / $total) * 100, 1) : 0;
                @endphp
                <div class="text-center p-4 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-lg hover:shadow-md transition">
                    <div class="text-3xl mb-2">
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
                    <div class="text-2xl font-bold text-indigo-600 mb-1">{{ $percentage }}%</div>
                    <div class="text-xs text-gray-600 font-medium">{{ $category->name }}</div>
                    <div class="text-xs text-gray-500 mt-1">{{ $category->elements_count }} títulos</div>
                    
                    <!-- Barra de progreso -->
                    <div class="mt-3 bg-gray-200 rounded-full h-2 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-full rounded-full transition-all duration-500" 
                             style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @auth
        @if(auth()->user()->isAdmin())
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 border-2 border-indigo-200 rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 flex items-center">
                            <span class="mr-2">👨‍💼</span>
                            Panel de Administrador
                        </h3>
                        <p class="text-gray-600">Gestiona las categorías y añade nuevos elementos</p>
                    </div>
                    <a href="{{ route('categories.create') }}" 
                       class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-md hover:shadow-lg">
                        ➕ Añadir Título
                    </a>
                </div>
            </div>
        @endif
    @endauth
</div>
@endsection