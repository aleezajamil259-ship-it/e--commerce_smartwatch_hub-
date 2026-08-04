<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = null;

        if ($request->filled('category')) {
            $activeCategory = Category::query()
                ->where('slug', $request->category)
                ->where('is_active', true)
                ->first();
        }

        $search = trim((string) $request->input('search', ''));

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when(
                $activeCategory,
                fn ($query) => $query->where('category_id', $activeCategory->id)
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('shop', compact('products', 'activeCategory', 'search'));
    }
}
