<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $bestSellers = Product::bestSellers()
                             ->where('stock_quantity', '>', 0)
                             ->where('status', 'tersedia')
                             ->take(8)
                             ->get();
        $newStock = Product::newStock()
                          ->where('stock_quantity', '>', 0)
                          ->where('status', 'tersedia')
                          ->take(8)
                          ->get();

        return view('home', compact('bestSellers', 'newStock'));
    }

    public function catalog(Request $request)
    {
        $query = Product::query();

        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Filter by brand if provided
        if ($request->has('brand') && $request->brand) {
            $query->where('brand', $request->brand);
        }

        // Search by name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Special filters
        if ($request->has('filter')) {
            if ($request->filter === 'best-seller') {
                $query->where('is_best_seller', true);
            } elseif ($request->filter === 'new-stock') {
                $query->where('is_new_stock', true);
            }
        }

        $products = $query->paginate(12);

        // Get unique categories and brands for filters
        $categories = Product::distinct()->pluck('category')->filter()->values();
        $brands = Product::distinct()->pluck('brand')->filter()->values();

        return view('catalog', compact('products', 'categories', 'brands'));
    }

    public function show(Product $product)
    {
        // Get related products from same category (only available products)
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('stock_quantity', '>', 0)
            ->where('status', 'tersedia')
            ->take(4)
            ->get();

        return view('product', compact('product', 'relatedProducts'));
    }

    public function contact()
    {
        return view('contact');
    }
}
