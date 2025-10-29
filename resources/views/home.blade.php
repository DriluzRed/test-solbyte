@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl shadow-2xl p-12 mb-12 text-white">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-5xl font-bold mb-4">
            Bienvenido a Collection Manager
        </h1>
        <p class="text-xl mb-8 text-indigo-100">
            Gestiona tus colecciones de libros, coches, tecnología, establecimientos y entretenimiento en un solo lugar
        </p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('categories.index') }}" 
               class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-indigo-50 transition">
                Ver categorías
            </a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('elements.create') }}" 
                       class="bg-indigo-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-400 transition border-2 border-white">
                        Añadir Elemento
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" 
                   class="bg-indigo-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-400 transition border-2 border-white">
                    Registrarse
                </a>
            @endauth
        </div>
    </div>
</div>

<!-- Estadísticas -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
        <div class="text-4xl mb-2">📚</div>
        <div class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['total'] }}</div>
        <div class="text-gray-600">Total Elementos</div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
        <div class="text-4xl mb-2">🏷️</div>
        <div class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['categories'] }}</div>
        <div class="text-gray-600">Categorías</div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
        <div class="text-4xl mb-2">🖼️</div>
        <div class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['images'] }}</div>
        <div class="text-gray-600">Imágenes</div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-xl transition">
        <div class="text-4xl mb-2">👥</div>
        <div class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['users'] }}</div>
        <div class="text-gray-600">Usuarios</div>
    </div>
</div>

<!-- Categorías -->
<div class="mb-12">
    <h2 class="text-3xl font-bold text-gray-900 mb-6">Explorar por Categoría</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
        @foreach($categories as $category)
            <a href="{{ route('elements.index', ['category' => $category->id]) }}" 
               class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center hover:shadow-xl transition">
                <div class="text-5xl mb-4">📂</div>
                <div class="text-xl font-semibold text-gray-800">{{ $category->name }}</div>
            </a>
        @endforeach
    </div>
</div>

<!-- Elementos Recientes -->
<div class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Añadidos Recientemente</h2>
        <a href="{{ route('elements.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
            Ver todos →
        </a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($recentItems as $item)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <a href="{{ route('elements.show', $item) }}">
                    @if($item->main_image)
                        <img src="{{ asset('storage/' . $item->main_image) }}" 
                             alt="{{ $item->title }}"
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                            <span class="text-6xl">📦</span>
                        </div>
                    @endif
                </a>

                <div class="p-4">
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-indigo-600 bg-indigo-100 rounded-full mb-2">
                        {{ $item->category->name }}
                    </span>

                    <h3 class="text-lg font-semibold text-gray-900 mb-2 truncate">
                        <a href="{{ route('elements.show', $item) }}" class="hover:text-indigo-600">
                            {{ $item->title }}
                        </a>
                    </h3>

                    <div class="text-sm text-gray-600">
                        @if($item->author)
                            <p class="truncate">✍️ {{ $item->author }}</p>
                        @elseif($item->brand)
                            <p class="truncate">🏭 {{ $item->brand }}</p>
                        @elseif($item->director)
                            <p class="truncate">🎬 {{ $item->director }}</p>
                        @endif
                        
                        @if($item->year)
                            <p>📅 {{ $item->year }}</p>
                        @endif
                    </div>

                    <a href="{{ route('elements.show', $item) }}" 
                       class="mt-3 block text-center bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
                        Ver detalles
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection