<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = Enquiry::with('bike', 'user')
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('user_id', '!=', null)->where('is_read', false);
            }])
            ->latest()
            ->paginate(10);

        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function update(Request $request, $id)
    {
        $enquiry = Enquiry::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,contacted,completed,cancelled',
            'admin_remarks' => 'nullable|string'
        ]);

        $enquiry->update([
            'status' => $request->status,
            'admin_remarks' => $request->admin_remarks,
        ]);

        return back()->with('success', 'Enquiry updated successfully!');
    }

        public function show($id)
{
        $enquiry = Enquiry::with('messages')->findOrFail($id);
        $enquiry->messages()->where('user_id', '!=', null)->update(['is_read' => true]);
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate(['message' => 'required|string']);
        $enquiry = Enquiry::findOrFail($id);
        
        $msg = $enquiry->messages()->create([
            'user_id' => null,
            'message' => $request->message,
            'is_read' => false 
        ]);
        
        $enquiry->update([
            'status' => 'contacted',
            'is_deleted_by_user' => false
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg->message,
                'time' => $msg->created_at->timezone('Asia/Kolkata')->format('h:i A'),
                'date' => $msg->created_at->isToday() ? 'Today' : $msg->created_at->timezone('Asia/Kolkata')->format('d M'),
            ]);
        }

        return back()->with('success', 'Reply sent to customer!');
    }
}