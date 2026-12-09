<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function home()
    {
        $categories = Category::orderBy('name')->get();

        $categoryCounts = Product::where('status', '!=', 'quarantine')
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $featuredProducts = Product::with(['category', 'supplier'])
            ->where('status', 'available')
            ->where('stock', '>', 0)
            ->latest()
            ->limit(4)
            ->get();

        $totalAvailable = Product::where('status', 'available')
            ->where('stock', '>', 0)
            ->count();

        return view('public.home', compact(
            'categories',
            'categoryCounts',
            'featuredProducts',
            'totalAvailable'
        ));
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with(['category', 'supplier'])
            ->where('status', '!=', 'quarantine');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('species_morph', 'ilike', "%{$search}%")
                  ->orWhere('sku', 'ilike', "%{$search}%")
                  ->orWhere('description', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('type')) {
            if ($request->type === 'live') {
                $query->where('is_live_animal', true);
            } elseif ($request->type === 'supply') {
                $query->where('is_live_animal', false);
            }
        }

        match ($request->input('sort')) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default      => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        return view('public.catalog.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        abort_if($product->status === 'quarantine', 404);

        $product->load(['category', 'supplier']);

        $relatedProducts = Product::with(['category', 'supplier'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'available')
            ->where('stock', '>', 0)
            ->latest()
            ->limit(4)
            ->get();

        return view('public.catalog.show', compact('product', 'relatedProducts'));
    }
}
