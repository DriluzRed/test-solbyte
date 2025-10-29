@extends('layouts.app')

@section('title', 'Editar: ' . $element->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="text-sm text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-indigo-600">Inicio</a>
            <span class="mx-2">/</span>
            <a href="{{ route('elements.index') }}" class="hover:text-indigo-600">Elementos</a>
            <span class="mx-2">/</span>
            <a href="{{ route('elements.show', $element) }}" class="hover:text-indigo-600">{{ $element->title }}</a>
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
                Editar Elemento
            </h1>
            <p class="text-indigo-100 mt-2">Modifica la información de "{{ $element->title }}"</p>
        </div>

        <!-- Imagen actual -->
        @if($element->image)
            <div class="bg-gray-50 border-b p-4">
                <p class="text-sm text-gray-600 mb-2">Imagen actual:</p>
                <img src="{{ asset('storage/' . $element->image) }}" 
                     alt="{{ $element->title }}"
                     class="w-32 h-48 object-cover rounded-lg shadow-md">
            </div>
        @endif

        <!-- Formulario -->
        <form method="POST" action="{{ route('elements.update', $element) }}" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            @method('PUT')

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
                                {{ old('category_id', $element->category_id) == $category->id ? 'selected' : '' }}>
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
                           value="{{ old('title', $element->title) }}"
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
                           value="{{ old('director', $element->director) }}"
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
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $element->description) }}</textarea>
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
                           value="{{ old('release_year', $element->release_year) }}"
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
                           value="{{ old('duration', $element->duration) }}"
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
                           value="{{ old('rating', $element->rating) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('rating') border-red-500 @enderror">
                    @error('rating')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <span class="mr-1">⚠️</span>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Cambiar Imagen Principal -->
            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                    {{ $element->image ? 'Cambiar Imagen Principal' : 'Imagen Principal' }}
                </label>
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept="image/*"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                       onchange="previewImage(event)">
                <p class="mt-2 text-sm text-gray-500">
                    {{ $element->image ? 'Deja vacío para mantener la imagen actual' : 'Formatos: JPG, PNG, WEBP. Máximo 2MB' }}
                </p>
                
                <!-- Vista previa -->
                <div id="imagePreview" class="mt-4 hidden">
                    <p class="text-sm text-gray-600 mb-2">Nueva imagen:</p>
                    <img id="preview" src="" alt="Vista previa" class="w-32 h-48 object-cover rounded-lg shadow-md">
                </div>
            </div>

            <!-- Agregar más imágenes a la galería -->
            <div>
                <label for="gallery_images" class="block text-sm font-semibold text-gray-700 mb-2">
                    Agregar Más Imágenes a la Galería
                </label>
                <input type="file" 
                       id="gallery_images" 
                       name="gallery_images[]" 
                       accept="image/*"
                       multiple
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <p class="mt-2 text-sm text-gray-500">Las nuevas imágenes se agregarán a la galería existente</p>
            </div>

            <!-- Galería actual -->
            @if($element->images->isNotEmpty())
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Galería Actual</h3>
                    <div class="grid grid-cols-3 md:grid-cols-5 gap-4">
                        @foreach($element->images as $image)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $image->image_path) }}" 
                                     alt="Imagen {{ $loop->iteration }}"
                                     class="w-full h-24 object-cover rounded shadow">
                                <form method="POST" 
                                      action="{{ route('elements.images.destroy', $image) }}" 
                                      class="absolute top-1 right-1"
                                      onsubmit="return confirm('¿Eliminar esta imagen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 text-white p-1 rounded text-xs hover:bg-red-600 opacity-0 group-hover:opacity-100 transition">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Botones -->
            <div class="flex space-x-4 pt-6 border-t">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-md hover:shadow-lg">
                    💾 Guardar Cambios
                </button>
                <a href="{{ route('elements.show', $element) }}" 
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
                Eliminar este elemento es una acción irreversible. Se eliminarán también todas las imágenes asociadas.
            </p>
            
            <form method="POST" 
                  action="{{ route('elements.destroy', $element) }}" 
                  onsubmit="return confirm('⚠️ ¿Estás completamente seguro de que deseas eliminar este elemento?\n\nEsta acción NO se puede deshacer.');">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-700 transition">
                    🗑️ Eliminar Elemento
                </button>
            </form>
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