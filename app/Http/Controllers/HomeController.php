<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Element;
use App\Models\Category;
use App\Models\User;
use App\Models\ElementImage;

class HomeController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $stats = [
            'total' => Element::count(),
            'categories' => Category::count(),
            'images' => ElementImage::count(),
            'users' => User::count(),
        ];

        // Categorías con conteo de items
        $categories = Category::withCount('elements')->get();

        // Elementos recientes (últimos 8)
        $recentItems = Element::with('category')
            ->latest()
            ->limit(8)
            ->get();

        return view('home', compact('stats', 'categories', 'recentItems'));
    }
}
