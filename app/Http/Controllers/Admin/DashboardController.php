<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bike;
use App\Models\Enquiry;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalBikes = Bike::count();
        $availableBikes = Bike::where('status', 'available')->count();
        $soldBikes = Bike::where('status', 'sold')->count();
        
        $totalUsers = User::where('is_admin', false)->count();
        $totalEnquiries = Enquiry::count();
        
        // Recent data
        $recentEnquiries = Enquiry::with('bike', 'user')
            ->latest()
            //->take(5)
            ->get();
            
        $recentBikes = Bike::with('brand', 'category')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBikes', 
            'availableBikes', 
            'soldBikes', 
            'totalUsers', 
            'totalEnquiries',
            'recentEnquiries',
            'recentBikes'
        ));
    }
}