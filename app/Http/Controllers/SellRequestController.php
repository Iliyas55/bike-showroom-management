<?php

namespace App\Http\Controllers;

use App\Models\SellRequest;
use Illuminate\Http\Request;

class SellRequestController extends Controller
{
    public function index()
    {
        \App\Models\SellRequest::where('user_id', auth()->id())
            ->where('status', '!=', 'pending')
            ->update(['is_read_by_user' => true]);

        $requests = SellRequest::where('user_id', auth()->id())
            ->with('images')
            ->latest()
            ->paginate(10);

        return view('customer.sell-requests.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|numeric',
            'km_driven' => 'required|numeric',
            'expected_price' => 'required|numeric',
            'condition' => 'required|string',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $sellRequest = SellRequest::create([
            'user_id' => auth()->id(),
            'brand' => $request->brand,
            'model' => $request->model,
            'year' => $request->year,
            'km_driven' => $request->km_driven,
            'expected_price' => $request->expected_price,
            'condition' => $request->condition,
            'description' => $request->description,
            'status' => 'pending'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('sell_requests', 'public');
                $sellRequest->images()->create([
                    'image_path' => $path
                ]);
            }
        }

        return back()->with('success', 'Your sell request has been submitted! Our team will review it soon.');
    }

    public function destroy($id)
    {
        $request = SellRequest::where('user_id', auth()->id())->findOrFail($id);
        $request->delete();
        return back()->with('success', 'Sell request deleted successfully!');
    }
}