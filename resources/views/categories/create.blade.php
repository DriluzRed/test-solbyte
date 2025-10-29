@extends('layouts.app')

@section('title', 'Crear Categoría')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('categories.index') }}" class="hover:text-indigo-600">Categorías</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">Crear Categoría</span>
        </nav>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
            <h1 class="text-3xl font-bold flex items-center">
                <span class="mr-3">➕</span>
                Crear Nueva Categoría
            </h1>
            <p class="text-indigo-100 mt-2">Define una nueva categoría para organizar tus elementos</p>
        </div>

        <!-- Formulario -->
        <form method="POST" action="{{ route('categories.store') }}" class="p-8 space-y-6">
            @csrf

            <!-- Nombre de la categoría -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nombre de la Categoría *
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       required
                       value="{{ old('name') }}"
                       placeholder="Ej: Acción, Comedia, Drama..."
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror"
                       autofocus>
                @error('name')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <span class="mr-1">⚠️</span>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-2 text-sm text-gray-500">
                    El slug se generará automáticamente a partir del nombre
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
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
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

            <!-- Ejemplo de vista previa -->
            <div class="bg-indigo-50 border-2 border-indigo-200 rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                    <span class="mr-2">👁️</span>
                    Vista previa
                </h3>
                <div class="bg-white rounded-lg p-4 shadow-md">
                    <div class="text-4xl mb-3 text-center">🎬</div>
                    <h4 class="text-lg font-bold text-gray-900 text-center mb-2" id="preview-name">
                        Nombre de la Categoría
                    </h4>
                    <p class="text-sm text-gray-600 text-center" id="preview-description">
                        La descripción aparecerá aquí
                    </p>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex space-x-4 pt-6 border-t">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-md hover:shadow-lg">
                    ✅ Crear Categoría
                </button>
                <a href="{{ route('categories.index') }}" 
                   class="px-6 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700 font-semibold transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

    <!-- Consejos -->
    <div class="mt-6 bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg">
        <div class="flex">
            <div class="flex-shrink-0">
                <span class="text-2xl">💡</span>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-semibold text-blue-900">Consejos para crear categorías</h3>
                <ul class="mt-2 text-sm text-blue-700 space-y-1 list-disc list-inside">
                    <li>Usa nombres claros y específicos</li>
                    <li>Evita crear categorías demasiado similares</li>
                    <li>La descripción ayuda a los usuarios a entender el contenido</li>
                    <li>Puedes editar la categoría después de crearla</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Vista previa en tiempo real
document.getElementById('name').addEventListener('input', function(e) {
    const previewName = document.getElementById('preview-name');
    previewName.textContent = e.target.value || 'Nombre de la Categoría';
});

document.getElementById('description').addEventListener('input', function(e) {
    const previewDesc = document.getElementById('preview-description');
    previewDesc.textContent = e.target.value || 'La descripción aparecerá aquí';
});
</script>
@endsection