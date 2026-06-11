<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Home page - hero + featured + categories
     */
    public function index()
    {
        $featured  = Product::featured()->inStock()->take(8)->get();
        $newArrivals = Product::inStock()->latest()->take(12)->get();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('Home', compact('featured', 'newArrivals', 'categories'));
    }

    /**
     * All products with filter/search
     */
    public function products(Request $request)
    {
        $query = Product::inStock();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name'       => $query->orderBy('name', 'asc'),
            default      => $query->latest(),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('Products', compact('products', 'categories'));
    }

    /**
     * Single product detail
     */
    public function show(Product $product)
    {
        $related = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->inStock()
            ->take(4)
            ->get();

        return view('Product detail', compact('product', 'related'));
    }

    /**
     * Featured products page
     */
    public function featured()
    {
        $products   = Product::featured()->inStock()->paginate(12);
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('Products', compact('products', 'categories'));
    }
}