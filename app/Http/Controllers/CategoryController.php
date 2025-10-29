<?php

namespace App\Http\Controllers;

use App\Models\Element;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('elements')
            ->with(['elements' => function ($query) {
                $query->latest()->limit(3);
            }])
            ->get();

        $categories->each(function ($category) {
            $category->recent_elements = $category->elements;
        });

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'El nombre de la categoría es obligatorio',
            'name.unique' => 'Ya existe una categoría con este nombre',
            'name.max' => 'El nombre no puede tener más de 255 caracteres',
            'description.max' => 'La descripción no puede tener más de 500 caracteres',
        ]);

        // Generar slug automáticamente
        $validated['slug'] = Str::slug($validated['name']);

        // Verificar que el slug sea único
        $counter = 1;
        $originalSlug = $validated['slug'];
        while (Category::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $category = Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $sort = request('sort', 'latest');

        $query = $category->elements();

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
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $elements = $query->paginate(12)->withQueryString();

        return view('categories.show', compact('category', 'elements'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'El nombre de la categoría es obligatorio',
            'name.unique' => 'Ya existe una categoría con este nombre',
            'name.max' => 'El nombre no puede tener más de 255 caracteres',
            'description.max' => 'La descripción no puede tener más de 500 caracteres',
        ]);

        // Regenerar slug si el nombre cambió
        if ($validated['name'] !== $category->name) {
            $validated['slug'] = Str::slug($validated['name']);

            // Verificar que el slug sea único
            $counter = 1;
            $originalSlug = $validated['slug'];
            while (Category::where('slug', $validated['slug'])->where('id', '!=', $category->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $category->update($validated);

        return redirect()->route('categories.show', $category->slug)
            ->with('success', 'Categoría actualizada exitosamente.');
    }


    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Category $category)
    {
        if ($category->elements()->count() > 0) {
            return back()->with('error', 'No se puede eliminar una categoría que tiene elementos asociados. Por favor, elimina o reasigna los elementos primero.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Categoría eliminada exitosamente.');
    }

    //para las rutas api
    
    public function apiIndex()
    {
        $categories = Category::withCount('elements')->get();
        return response()->json($categories);
    }

    public function apiShow(Category $category)
    {
        $category->load('elements');
        return response()->json($category);
    }
}
