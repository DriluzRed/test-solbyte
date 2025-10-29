@extends('layouts.app')

@section('title', $element->title)

@section('content')
<div class="space-y-8">
    <!-- Breadcrumb y acciones -->
    <div class="flex justify-between items-center">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('categories.show', $element->category) }}" class="hover:text-indigo-600">
                {{ $element->category->name }}
            </a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ $element->title }}</span>
        </nav>
        
        @auth
            @if(auth()->user()->isAdmin())
                <div class="flex space-x-2">
                    <a href="{{ route('elements.edit', $element) }}" 
                       class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm font-medium flex items-center space-x-2">
                        <span>✏️</span>
                        <span>Editar</span>
                    </a>
                    
                    <form method="POST" action="{{ route('elements.destroy', $element) }}" 
                          onsubmit="return confirm('⚠️ ¿Estás seguro de eliminar este elemento?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm font-medium flex items-center space-x-2">
                            <span>🗑️</span>
                            <span>Eliminar</span>
                        </button>
                    </form>
                </div>
            @endif
        @endauth
    </div>

    <!-- Contenido principal -->
    <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
        <div class="md:flex">
            <!-- Imagen principal -->
            <div class="md:w-2/5">
                @if($element->image)
                    <img src="{{ asset('storage/' . $element->image) }}" 
                         alt="{{ $element->title }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full min-h-[500px] bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                        <span class="text-9xl">🎬</span>
                    </div>
                @endif
            </div>

            <!-- Información -->
            <div class="md:w-3/5 p-8">
                <!-- Categoría -->
                <a href="{{ route('categories.show', $element->category) }}" 
                   class="inline-block px-3 py-1 text-sm font-semibold text-indigo-600 bg-indigo-100 rounded-full mb-4 hover:bg-indigo-200 transition">
                    {{ $element->category->name }}
                </a>

                <!-- Título -->
                <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $element->title }}</h1>

                <!-- Rating -->
                <div class="flex items-center space-x-4 mb-6">
                    <div class="flex items-center bg-yellow-50 px-4 py-2 rounded-lg">
                        <span class="text-yellow-500 text-2xl mr-2">⭐</span>
                        <span class="text-2xl font-bold text-gray-900">{{ number_format($element->rating, 1) }}</span>
                        <span class="text-gray-500 ml-1">/10</span>
                    </div>
                </div>

                <!-- Información principal -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-500 mb-1">Director</div>
                        <div class="font-semibold text-gray-900">{{ $element->director }}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-500 mb-1">Año de Estreno</div>
                        <div class="font-semibold text-gray-900">{{ $element->release_year }}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-500 mb-1">Duración</div>
                        <div class="font-semibold text-gray-900">{{ $element->duration }} minutos</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-500 mb-1">Categoría</div>
                        <div class="font-semibold text-gray-900">{{ $element->category->name }}</div>
                    </div>
                </div>

                <!-- Descripción -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                        <span class="mr-2">📝</span>
                        Sinopsis
                    </h3>
                    <p class="text-gray-700 leading-relaxed">{{ $element->description }}</p>
                </div>

                <!-- Metadatos adicionales -->
                <div class="border-t pt-4">
                    <div class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                        <div>
                            <span class="font-medium">Añadido:</span> 
                            {{ $element->created_at->format('d/m/Y') }}
                        </div>
                        <div>
                            <span class="font-medium">Actualizado:</span> 
                            {{ $element->updated_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Galería de imágenes -->
    @if($element->images->isNotEmpty())
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="mr-3">🖼️</span>
                Galería de Imágenes
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($element->images as $image)
                    <div class="relative group">
                        <img src="{{ asset('storage/' . $image->image_url) }}" 
                             alt="Imagen {{ $loop->iteration }}"
                             class="w-full h-48 object-cover rounded-lg shadow-md hover:shadow-xl transition cursor-pointer"
                             onclick="openImageModal('{{ asset('storage/' . $image->image_url) }}')">
                        
                        @auth
                            @if(auth()->user()->isAdmin())
                                <form method="POST" action="{{ route('elements.images.destroy', $image) }}" 
                                      class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity"
                                      onsubmit="return confirm('¿Eliminar esta imagen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-600 text-white p-2 rounded-full hover:bg-red-700 shadow-lg">
                                        🗑️
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Elementos relacionados -->
    @if($relatedElements->isNotEmpty())
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="mr-3">🎬</span>
                Más de {{ $element->category->name }}
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedElements as $related)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                        <a href="{{ route('elements.show', $related) }}">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" 
                                     alt="{{ $related->title }}"
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                    <span class="text-5xl">🎬</span>
                                </div>
                            @endif
                        </a>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-900 mb-1 truncate">
                                <a href="{{ route('elements.show', $related) }}" class="hover:text-indigo-600">
                                    {{ $related->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-gray-600">{{ $related->release_year }}</p>
                            <div class="flex items-center mt-2">
                                <span class="text-yellow-500 mr-1">⭐</span>
                                <span class="text-sm font-semibold">{{ number_format($related->rating, 1) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<!-- Modal para ver imágenes en grande -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden flex items-center justify-center p-4" onclick="closeImageModal()">
    <img id="modalImage" src="" alt="Imagen ampliada" class="max-w-full max-h-full rounded-lg shadow-2xl">
</div>

<script>
function openImageModal(imageSrc) {
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('modalImage').src = imageSrc;
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// Cerrar con ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});
</script>
@endsection