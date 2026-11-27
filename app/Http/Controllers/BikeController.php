<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class BikeController extends Controller
{
    public function index(Request $request)
    {
        $query = Bike::where('status', 'available')
            ->with('brand', 'category', 'images');

        // ========== Search (name ya brand) ==========
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhereHas('brand', function ($bq) use ($search) {
                      $bq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // ========== Filter: Brand ==========
        if ($request->filled('brand')) {
            $query->where('brand_id', $request->input('brand'));
        }

        // ========== Filter: Category ==========
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // ========== Filter: Price range ==========
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // ========== Filter: Year ==========
        if ($request->filled('year')) {
            $query->where('year', $request->input('year'));
        }

        // ========== Filter: Condition ==========
        if ($request->filled('condition')) {
            $query->where('condition', $request->input('condition'));
        }

        // ========== Sorting ==========
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->latest();
                break;
        }

        // ========== Pagination ==========
        $bikes = $query->paginate(9)->withQueryString();

        // ========== Filter dropdowns ke liye data ==========
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        // Year dropdown ke liye: bikes table se distinct years
        $years = Bike::select('year')->distinct()->orderBy('year', 'desc')->pluck('year');

        return view('customer.bikes.index', compact('bikes', 'brands', 'categories', 'years'));
    }

    public function show($id)
    {
        $bike = Bike::with('brand', 'category', 'images')
            ->where('status', 'available')
            ->findOrFail($id);

        // Related bikes (same category, alag bike)
        $relatedBikes = Bike::where('status', 'available')
            ->where('category_id', $bike->category_id)
            ->where('id', '!=', $bike->id)
            ->with('brand', 'images')
            ->take(4)
            ->get();

        return view('customer.bikes.show', compact('bike', 'relatedBikes'));
    }
}