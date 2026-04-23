<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter harga
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort
        match($request->get('sort', 'popular')) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest'     => $query->orderBy('created_at', 'desc'),
            default      => $query->orderBy('id', 'asc'),
        };

        $products   = $query->paginate(6)->withQueryString();
        $categories = Product::select('category')
                        ->distinct()
                        ->whereNotNull('category')
                        ->get();
        $counts     = Product::selectRaw('category, count(*) as total')
                        ->groupBy('category')
                        ->pluck('total', 'category');

        return view('products.index', compact('products', 'categories', 'counts'));
    }

    public function show(string $slug)
    {
        $product = Product::with('reviews')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('products.show', compact('product'));
    }
}