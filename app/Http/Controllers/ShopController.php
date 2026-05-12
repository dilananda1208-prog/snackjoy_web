<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        $bestSellers = Product::orderBy('sold_count', 'desc')->take(8)->get();
        return view('shop.index', compact('products', 'categories', 'bestSellers'));
    }

    public function shop(Request $request)
    {
        $categories = Category::all();
        $query = Product::with('category');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('dietary')) {
            $query->where('dietary_tags', 'like', '%' . $request->dietary . '%');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'best_seller':
                    $query->orderBy('sold_count', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->withQueryString();
        $selectedCategory = $request->category;
        $selectedDietary = $request->dietary;

        return view('shop.shop', compact('products', 'categories', 'selectedCategory', 'selectedDietary'));
    }

    public function show($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();
        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
