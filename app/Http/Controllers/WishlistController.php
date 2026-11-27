<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Wishlist page dikhane ke liye
    public function index()
    {
        $wishlists = Wishlist::with('bike.brand', 'bike.images')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.wishlist.index', compact('wishlists'));
    }

    // Wishlist mein add/remove toggle karne ke liye
    public function toggle($bikeId)
    {
        $bike = Bike::findOrFail($bikeId);
        $userId = Auth::id();

        $existing = Wishlist::where('user_id', $userId)->where('bike_id', $bikeId)->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Bike removed from wishlist!');
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'bike_id' => $bikeId,
            ]);
            return back()->with('success', 'Bike added to wishlist!');
        }
    }
}