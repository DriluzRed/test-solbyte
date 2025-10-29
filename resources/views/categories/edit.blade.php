@extends('layouts.app')

@section('title', 'Editar Categoría: ' . $category->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('categories.index') }}" class="hover:text-indigo-600">Categorías</a>
            <span class="mx-2">/</span>
            <a href="{{ route('categories.show', $category) }}" class="hover:text-indigo-600">{{ $category->name }}</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">Editar</span>
        </nav>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
            <h1 class="text-3xl font-bold flex items-center">
                <span class="mr-3">✏️</span>
                Editar Categoría
            </h1>
            <p class="text-indigo-100 mt-2">Modifica la información de la categoría "{{ $category->name }}"</p>
        </div>

        <!-- Información actual -->
        <div class="bg-gray-50 border-b p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Elementos en esta categoría:</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ $category->elements()->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Creada:</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $category->created_at->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Slug actual:</p>
                    <p class="text-sm font-mono font-semibold text-gray-900">{{ $category->slug }}</p>
                </div>
            </div>
        </div>

        <!-- Formulario -->
        <form method="POST" action="{{ route('categories.update', $category) }}" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Nombre de la categoría -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nombre de la Categoría *
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       required
                       value="{{ old('name', $category->name) }}"
                       placeholder="Ej: Acción, Comedia, Drama..."
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <span class="mr-1">⚠️</span>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-2 text-sm text-gray-500">
                    Si cambias el nombre, el slug se actualizará automáticamente
                </p>
            </div>

            <!-- Descripción -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                    Descripción
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="4"
                          placeholder="Describe brevemente el tipo de contenido que incluirá esta categoría..."
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <span class="mr-1">⚠️</span>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-2 text-sm text-gray-500">
                    Máximo 500 caracteres
                </p>
            </div>

            <!-- Vista previa -->
            <div class="bg-indigo-50 border-2 border-indigo-200 rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                    <span class="mr-2">👁️</span>
                    Vista previa
                </h3>
                <div class="bg-white rounded-lg p-4 shadow-md">
                    <div class="text-4xl mb-3 text-center">🎬</div>
                    <h4 class="text-lg font-bold text-gray-900 text-center mb-2" id="preview-name">
                        {{ $category->name }}
                    </h4>
                    <p class="text-sm text-gray-600 text-center" id="preview-description">
                        {{ $category->description ?? 'Sin descripción' }}
                    </p>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex space-x-4 pt-6 border-t">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-md hover:shadow-lg">
                    💾 Guardar Cambios
                </button>
                <a href="{{ route('categories.show', $category->slug) }}" 
                   class="px-6 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 font-semibold transition">
                    Cancelar
                </a>
            </div>
        </form>

        <!-- Zona de peligro -->
        <div class="bg-red-50 border-t-2 border-red-200 p-6">
            <h3 class="text-lg font-bold text-red-900 mb-2 flex items-center">
                <span class="mr-2">⚠️</span>
                Zona de Peligro
            </h3>
            <p class="text-sm text-red-700 mb-4">
                Eliminar esta categoría es una acción irreversible. 
                @if($category->elements()->count() > 0)
                    <strong>Esta categoría tiene {{ $category->elements()->count() }} elemento(s) asociado(s) y no puede ser eliminada.</strong>
                @else
                    Asegúrate de que realmente deseas eliminarla.
                @endif
            </p>
            
            @if($category->elements()->count() == 0)
                <form method="POST" 
                      action="{{ route('categories.destroy', $category) }}" 
                      onsubmit="return confirm('⚠️ ¿Estás completamente seguro de que deseas eliminar esta categoría?\n\nEsta acción NO se puede deshacer.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-700 transition">
                        🗑️ Eliminar Categoría
                    </button>
                </form>
            @else
                <button disabled 
                        class="bg-gray-400 text-white px-6 py-2 rounded-lg font-semibold cursor-not-allowed">
                    🗑️ No se puede eliminar (tiene elementos)
                </button>
            @endif
        </div>
    </div>

    <!-- Advertencia -->
    @if($category->elements()->count() > 0)
        <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <span class="text-2xl">⚠️</span>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-semibold text-yellow-900">No se puede eliminar esta categoría</h3>
                    <p class="mt-2 text-sm text-yellow-700">
                        Esta categoría tiene <strong>{{ $category->elements()->count() }} elemento(s)</strong> asociado(s). 
                        Para poder eliminarla, primero debes eliminar o reasignar todos los elementos a otra categoría.
                    </p>
                    <a href="{{ route('categories.show', $category) }}" 
                       class="mt-3 inline-block text-sm text-yellow-800 underline hover:text-yellow-900">
                        Ver elementos de esta categoría →
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
// Vista previa en tiempo real
document.getElementById('name').addEventListener('input', function(e) {
    const previewName = document.getElementById('preview-name');
    previewName.textContent = e.target.value || 'Nombre de la Categoría';
});

document.getElementById('description').addEventListener('input', function(e) {
    const previewDesc = document.getElementById('preview-description');
    previewDesc.textContent = e.target.value || 'Sin descripción';
});
</script>
@endsection