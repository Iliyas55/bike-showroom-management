<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('bikes')->latest()->paginate(10);
        return view('admin.brands.index', compact('brands'));
    }

        public function store(Request $request)
    {
        // Agar dropdown se normal brand select hui hai (custom nahi)
        if ($request->has('brand_select') && $request->brand_select !== 'custom') {
            $request->merge(['name' => $request->brand_select]);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
        ]);

        Brand::create(['name' => $request->name]);

        return back()->with('success', 'Brand added successfully!');
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
        ]);

        $brand->update(['name' => $request->name]);

        return back()->with('success', 'Brand updated successfully!');
    }

    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        
        // Check if brand has bikes
        if ($brand->bikes()->count() > 0) {
            return back()->with('error', 'Cannot delete this brand because it has bikes linked to it. Delete those bikes first.');
        }

        $brand->delete();
        return back()->with('success', 'Brand deleted successfully!');
    }
}