<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bike;
use App\Models\Brand;
use App\Models\Category;
use App\Models\BikeImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BikeController extends Controller
{
    public function index()
    {
        $bikes = Bike::with('brand', 'category', 'images')->latest()->paginate(10);
        return view('admin.bikes.index', compact('bikes'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.bikes.create', compact('brands', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1990|max:' . date('Y'),
            'registration_year' => 'required|integer|min:1990|max:' . date('Y'),
            'km_driven' => 'required|integer|min:0',
            'fuel_type' => 'required|in:Petrol,Electric,CNG',
            'engine_cc' => 'nullable|integer|min:1',
            'condition' => 'required|in:Excellent,Good,Fair',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'status' => 'required|in:available,sold',
            'is_featured' => 'boolean',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:10240'
        ]);

        $validated['is_featured'] = $request->has('is_featured');

        // Create Bike
        $bike = Bike::create($validated);

        // Handle Images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                // Store in storage/app/public/bikes
                $path = $image->store('bikes', 'public');
                
                BikeImage::create([
                    'bike_id' => $bike->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0, // Pehli image primary hogi
                ]);
            }
        }

        return redirect()->route('admin.bikes.index')->with('success', 'Bike added successfully!');
    }

    public function edit($id)
    {
        $bike = Bike::with('images')->findOrFail($id);
        $brands = Brand::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        return view('admin.bikes.edit', compact('bike', 'brands', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $bike = Bike::findOrFail($id);

        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1990|max:' . date('Y'),
            'registration_year' => 'required|integer|min:1990|max:' . date('Y'),
            'km_driven' => 'required|integer|min:0',
            'fuel_type' => 'required|in:Petrol,Electric,CNG',
            'engine_cc' => 'nullable|integer|min:1',
            'condition' => 'required|in:Excellent,Good,Fair',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'status' => 'required|in:available,sold',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $validated['is_featured'] = $request->has('is_featured');

        $bike->update($validated);

        // Add new images if uploaded
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('bikes', 'public');
                BikeImage::create([
                    'bike_id' => $bike->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        return redirect()->route('admin.bikes.index')->with('success', 'Bike updated successfully!');
    }

    public function destroy($id)
    {
        $bike = Bike::findOrFail($id);
        
        // Delete images from storage
        foreach ($bike->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $bike->delete(); // Database cascade delete handles bike_images table
        return redirect()->route('admin.bikes.index')->with('success', 'Bike deleted successfully!');
    }

        public function deleteImage($imageId)
        {
            $image = BikeImage::findOrFail($imageId);
            Storage::disk('public')->delete($image->image_path);
            $image->delete();

            return back()->with('success', 'Image deleted successfully!');
        }
}