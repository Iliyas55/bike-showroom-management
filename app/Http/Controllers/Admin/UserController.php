<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('is_admin', false)->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Admin ko deactivate hone se roken
        if ($user->is_admin) {
            return back()->with('error', 'You cannot deactivate an admin account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'Activated' : 'Deactivated';
        return back()->with('success', "User {$status} successfully!");
    }
}