@extends('layouts.app')

@section('title', 'Crear Elemento')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('elements.index') }}" class="hover:text-indigo-600">Elementos</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900">Crear Elemento</span>
        </nav>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
            <h1 class="text-3xl font-bold flex items-center">
                <span class="mr-3">➕</span>
                Crear Nuevo Elemento
            </h1>
            <p class="text-indigo-100 mt-2">Añade una nueva película o serie a la colección</p>
        </div>

        <!-- Formulario -->
        <form method="POST" action="{{ route('elements.store') }}" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf

            <!-- Categoría -->
            <div>
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    Categoría *
                </label>
                <select id="category_id" 
                        name="category_id" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('category_id') border-red-500 @enderror">
                    <option value="">Selecciona una categoría</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                                {{ old('category_id', $selectedCategory) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <span class="mr-1">⚠️</span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Título -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        Título *
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           required
                           value="{{ old('title') }}"
                           placeholder="Ej: Inception"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <span class="mr-1">⚠️</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Director -->
                <div>
                    <label for="director" class="block text-sm font-semibold text-gray-700 mb-2">
                        Director *
                    </label>
                    <input type="text" 
                           id="director" 
                           name="director" 
                           required
                           value="{{ old('director') }}"
                           placeholder="Ej: Christopher Nolan"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('director') border-red-500 @enderror">
                    @error('director')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <span class="mr-1">⚠️</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Descripción -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                    Descripción / Sinopsis *
                </label>
                <textarea id="description" 
                          name="description" 
                          required
                          rows="5"
                          placeholder="Describe la trama de la película o serie..."
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <span class="mr-1">⚠️</span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Año -->
                <div>
                    <label for="release_year" class="block text-sm font-semibold text-gray-700 mb-2">
                        Año de Estreno *
                    </label>
                    <input type="number" 
                           id="release_year" 
                           name="release_year" 
                           required
                           min="1900" 
                           max="{{ date('Y') + 5 }}"
                           value="{{ old('release_year', date('Y')) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('release_year') border-red-500 @enderror">
                    @error('release_year')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <span class="mr-1">⚠️</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Duración -->
                <div>
                    <label for="duration" class="block text-sm font-semibold text-gray-700 mb-2">
                        Duración (minutos) *
                    </label>
                    <input type="number" 
                           id="duration" 
                           name="duration" 
                           required
                           min="1"
                           max="500"
                           value="{{ old('duration') }}"
                           placeholder="120"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('duration') border-red-500 @enderror">
                    @error('duration')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <span class="mr-1">⚠️</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Rating -->
                <div>
                    <label for="rating" class="block text-sm font-semibold text-gray-700 mb-2">
                        Valoración (0-10) *
                    </label>
                    <input type="number" 
                           id="rating" 
                           name="rating" 
                           required
                           min="0"
                           max="10"
                           step="0.1"
                           value="{{ old('rating') }}"
                           placeholder="8.5"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('rating') border-red-500 @enderror">
                    @error('rating')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <span class="mr-1">⚠️</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Imagen Principal -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                    Imagen Principal (Póster)
                </label>
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept="image/*"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('image') border-red-500 @enderror"
                       onchange="previewImage(event)">
                @error('image')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <span class="mr-1">⚠️</span>
                        {{ $message }}
                    </p>
                @enderror
                <p class="mt-2 text-sm text-gray-500">Formatos: JPG, PNG, WEBP. Máximo 2MB</p>
                
                <!-- Vista previa -->
                <div id="imagePreview" class="mt-4 hidden">
                    <img id="preview" src="" alt="Vista previa" class="w-48 h-72 object-cover rounded-lg shadow-md">
                </div>
            </div>

            <!-- Galería de imágenes -->
            <div>
                <label for="gallery_images" class="block text-sm font-semibold text-gray-700 mb-2">
                    Galería de Imágenes
                </label>
                <input type="file" 
                       id="gallery_images" 
                       name="gallery_images[]" 
                       accept="image/*"
                       multiple
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <p class="mt-2 text-sm text-gray-500">Puedes seleccionar múltiples imágenes (máximo 2MB cada una)</p>
            </div>

            <!-- Botones -->
            <div class="flex space-x-4 pt-6 border-t">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-md hover:shadow-lg">
                    ✅ Crear Elemento
                </button>
                <a href="{{ route('elements.index') }}" 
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
                <h3 class="text-sm font-semibold text-blue-900">Consejos para crear elementos</h3>
                <ul class="mt-2 text-sm text-blue-700 space-y-1 list-disc list-inside">
                    <li>Usa títulos claros y completos</li>
                    <li>La descripción ayuda a los usuarios a decidir qué ver</li>
                    <li>Las imágenes de buena calidad mejoran la experiencia</li>
                    <li>Verifica que el año y la duración sean correctos</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection