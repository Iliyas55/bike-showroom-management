<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Brand;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
            $featuredBikes = Bike::where('status', 'available')
            ->where('is_featured', true)
            ->with('brand', 'category', 'images')
            // Sort by Condition (Excellent -> Good -> Fair) using SQL CASE
            ->orderByRaw("CASE 
                WHEN `condition` = 'Excellent' THEN 1 
                WHEN `condition` = 'Good' THEN 2 
                WHEN `condition` = 'Fair' THEN 3 
                ELSE 4 END ASC")
            ->latest()
            ->take(6)
            ->get();

        $latestBikes = Bike::where('status', 'available')
            ->with('brand', 'category', 'images')
            ->latest()
            ->take(8)
            ->get();

        $brands = Brand::withCount('bikes')->get();
        $categories = Category::withCount('bikes')->get();

        return view('home', compact('featuredBikes', 'latestBikes', 'brands', 'categories'));
    }
}