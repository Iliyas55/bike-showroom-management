<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnquiryController extends Controller
{
        // 1. Store function (Duplicate Check ke saath)
    public function store(Request $request)
    {
        $request->validate([
            'bike_id' => 'required|exists:bikes,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        $existingEnquiry = \App\Models\Enquiry::where('user_id', auth()->id())
        ->where('bike_id', $request->bike_id)
        ->where('is_deleted_by_user', false) // Yeh check zaroori hai
        ->first();

        if ($existingEnquiry) {
            return back()->with('error', 'You have already sent an enquiry for this bike.');
        }

        \App\Models\Enquiry::create([
            'user_id' => auth()->id(),
            'bike_id' => $request->bike_id,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Enquiry submitted successfully!');
    }

    // 2. Naya Destroy function (Delete ke liye)
    public function destroy($id)
    {
        $enquiry = \App\Models\Enquiry::where('user_id', auth()->id())->findOrFail($id);
        
        $enquiry->update(['is_deleted_by_user' => true]);

        return back()->with('success', 'Enquiry deleted successfully!');
    }

    public function index()
    {
        $enquiries = \App\Models\Enquiry::where('user_id', auth()->id())
            ->where('is_deleted_by_user', false) 
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('user_id', null)->where('is_read', false); 
            }])
            ->latest()
            ->paginate(10);

        return view('customer.enquiries.index', compact('enquiries')); 
    }

    public function show($id)
    {
        $enquiry = \App\Models\Enquiry::with('messages')
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        $enquiry->messages()->where('user_id', null)->update(['is_read' => true]);

        return view('customer.enquiries.show', compact('enquiry'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate(['message' => 'required|string']);
        $enquiry = \App\Models\Enquiry::where('user_id', auth()->id())->findOrFail($id);
        
        $enquiry->messages()->create([
            'user_id' => auth()->id(),
            'message' => $request->message,
            'is_read' => false
        ]);

        return back()->with('success', 'Reply sent!');
    }
}