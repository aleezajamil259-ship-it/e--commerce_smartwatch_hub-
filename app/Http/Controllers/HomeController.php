<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Slider;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('home', compact('sliders', 'products'));
    }
}
