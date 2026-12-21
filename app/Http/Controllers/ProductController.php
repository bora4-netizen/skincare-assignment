<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function home(): View
    {
        $featuredProducts = Product::query()
            ->latest()
            ->take(4)
            ->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'apiError' => null,
        ]);
    }

    public function index(Request $request): View
    {
        $paginator = Product::query()
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('products.index', [
            'products' => collect($paginator->items()),
            'paginator' => $paginator,
            'apiError' => null,
        ]);
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'url', 'max:2048'],
        ]);

        Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
        ]);

        return redirect()
            ->route('products.create')
            ->with('status', 'New product saved successfully.');
    }
}
