<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellRequest;
use Illuminate\Http\Request;

class SellRequestController extends Controller
{
    public function index()
    {
        $requests = SellRequest::with('user')->latest()->paginate(10);
        return view('admin.sell-requests.index', compact('requests'));
    }

    public function update(Request $request, $id)
    {
        $sellRequest = SellRequest::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_remarks' => 'nullable|string'
        ]);

        $sellRequest->update([
            'status' => $request->status,
            'admin_remarks' => $request->admin_remarks,
            'is_read_by_user' => false,
        ]);

        return back()->with('success', 'Sell request updated successfully!');
    }

    public function show($id)
    {
        $request = SellRequest::with(['user', 'images'])->findOrFail($id);
        return view('admin.sell-requests.show', compact('request'));
    }
}