<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount([
            'stereotypes',
            'services as public_services_count' => fn ($query) => $query->where('is_public', true),
        ])->orderBy('title')->get();

        $featuredServices = Service::with('category')
            ->where('is_public', true)
            ->latest()
            ->take(6)
            ->get();

        return view('inicio', compact('categories', 'featuredServices'));
    }

    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)
            ->with(['stereotypes' => fn ($query) => $query->orderBy('price')])
            ->firstOrFail();

        $publicServices = $category->services()
            ->where('is_public', true)
            ->latest()
            ->get();

        $allCategories = Category::orderBy('title')->get();

        return view('categories.show', compact('category', 'publicServices', 'allCategories'));
    }

    public function services(Request $request)
    {
        $selectedCategory = $request->query('categoria');
        $search = trim((string) $request->query('q', ''));

        $categories = Category::withCount([
            'services as public_services_count' => fn ($query) => $query->where('is_public', true),
        ])->orderBy('title')->get();

        $services = Service::with(['category', 'material'])
            ->where('is_public', true)
            ->when($selectedCategory, function ($query, $slug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('servicios', compact('services', 'categories', 'selectedCategory', 'search'));
    }

    public function showService(string $slug)
    {
        $service = Service::with(['category.stereotypes', 'material'])
            ->where('slug', $slug)
            ->where('is_public', true)
            ->firstOrFail();

        $relatedServices = Service::with('category')
            ->where('is_public', true)
            ->where('id', '!=', $service->id)
            ->where('category_id', $service->category_id)
            ->latest()
            ->take(3)
            ->get();

        return view('servicios.show', compact('service', 'relatedServices'));
    }
}
