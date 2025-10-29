<?php

namespace App\Http\Controllers;

use App\Models\Element;
use App\Models\Category;
use App\Models\ElementImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ElementController extends Controller
{
    /**
     * Mostrar listado de todos los elements
     */
    public function index(Request $request)
    {
        $query = Element::with('category', 'images');

        // Filtrar por categoría
        if ($request->filled('category')) {
            $query->filterByCategory($request->category);
        }

        // Buscar por título, director o descripción
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Ordenamiento
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'year':
                $query->orderBy('release_year', 'desc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $elements = $query->paginate(16)->withQueryString();
        
        // Categorías con conteo para el filtro
        $categories = Category::withCount('elements')->get();

        return view('elements.index', compact('elements', 'categories'));
    }

    /**
     * Mostrar un element específico
     */
    public function show(Element $element)
    {
        $element->load('category', 'images');
        
        // Elements relacionados de la misma categoría
        $relatedElements = Element::where('category_id', $element->category_id)
            ->where('id', '!=', $element->id)
            ->latest()
            ->limit(4)
            ->get();

        return view('elements.show', compact('element', 'relatedElements'));
    }

    /**
     * Mostrar formulario para crear un nuevo element
     */
    public function create(Request $request)
    {
        $categories = Category::all();
        $selectedCategory = $request->input('category');
        
        return view('elements.create', compact('categories', 'selectedCategory'));
    }

    /**
     * Guardar un nuevo element
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'director' => 'required|string|max:255',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'duration' => 'required|integer|min:1|max:500',
            'rating' => 'required|numeric|min:0|max:10|regex:/^\d+(\.\d{1})?$/',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'category_id.required' => 'Debes seleccionar una categoría',
            'title.required' => 'El título es obligatorio',
            'description.required' => 'La descripción es obligatoria',
            'director.required' => 'El director es obligatorio',
            'release_year.required' => 'El año de estreno es obligatorio',
            'release_year.min' => 'El año debe ser mayor a 1900',
            'release_year.max' => 'El año no puede ser mayor a ' . (date('Y') + 5),
            'duration.required' => 'La duración es obligatoria',
            'duration.min' => 'La duración debe ser al menos 1 minuto',
            'rating.required' => 'La valoración es obligatoria',
            'rating.regex' => 'La valoración debe tener máximo un decimal',
            'image.image' => 'El archivo debe ser una imagen',
            'image.max' => 'La imagen no puede pesar más de 2MB',
        ]);

        // Manejar imagen principal
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('elements', 'public');
        }

        $element = Element::create($validated);

        // Manejar galería de imágenes
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $image->store('gallery', 'public');
                ElementImage::create([
                    'element_id' => $element->id,
                    'image_url' => $path,
                ]);
            }
        }

        return redirect()->route('elements.show', $element)
            ->with('success', 'Elemento creado exitosamente.');
    }

    /**
     * Mostrar formulario para editar un element
     */
    public function edit(Element $element)
    {
        
        $categories = Category::all();
        $element->load('images');
        
        return view('elements.edit', compact('element', 'categories'));
    }

    /**
     * Actualizar un element existente
     */
    public function update(Request $request, Element $element)
    {

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'director' => 'required|string|max:255',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'duration' => 'required|integer|min:1|max:500',
            'rating' => 'required|numeric|min:0|max:10|regex:/^\d+(\.\d{1})?$/',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'category_id.required' => 'Debes seleccionar una categoría',
            'title.required' => 'El título es obligatorio',
            'description.required' => 'La descripción es obligatoria',
            'director.required' => 'El director es obligatorio',
            'release_year.required' => 'El año de estreno es obligatorio',
            'duration.required' => 'La duración es obligatoria',
            'rating.required' => 'La valoración es obligatoria',
        ]);

        // Actualizar imagen principal
        if ($request->hasFile('image')) {
            if ($element->image) {
                Storage::disk('public')->delete($element->image);
            }
            $validated['image'] = $request->file('image')->store('elements', 'public');
        }

        $element->update($validated);

        // Agregar nuevas imágenes a la galería
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $image->store('gallery', 'public');
                ElementImage::create([
                    'element_id' => $element->id,
                    'image_url' => $path,
                ]);
            }
        }

        return redirect()->route('elements.show', $element)
            ->with('success', 'Elemento actualizado exitosamente.');
    }

    /**
     * Eliminar un element
     */
    public function destroy(Element $element)
    {
        // Eliminar imagen principal
        if ($element->image) {
            Storage::disk('public')->delete($element->image);
        }

        // Eliminar imágenes de galería
        foreach ($element->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $element->delete();

        return redirect()->route('elements.index')
            ->with('success', 'Elemento eliminado exitosamente.');
    }

    /**
     * Eliminar una imagen de la galería
     */
    public function deleteImage(ElementImage $image)
    {
        Storage::disk('public')->delete($image->image_url);
        $image->delete();

        return back()->with('success', 'Imagen eliminada exitosamente.');
    }

    /**
     * Exportar listado a CSV
     */
    public function export(Request $request)
    {
        $query = Element::with('category');

        if ($request->filled('category')) {
            $query->filterByCategory($request->category);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $elements = $query->get();

        $filename = 'elements_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($elements) {
            $file = fopen('php://output', 'w');
            
            // BOM para UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados
            fputcsv($file, [
                'ID', 'Título', 'Categoría', 'Director', 'Año', 
                'Duración (min)', 'Rating', 'Descripción', 'Creado'
            ]);

            // Datos
            foreach ($elements as $element) {
                fputcsv($file, [
                    $element->id,
                    $element->title,
                    $element->category->name,
                    $element->director,
                    $element->release_year,
                    $element->duration,
                    $element->rating,
                    $element->description,
                    $element->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}