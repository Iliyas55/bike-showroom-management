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
        
        // get users count
        $activeUsersCount = User::where('is_admin', false)
            ->where('is_active', 1)
            ->count();
        return view('admin.users.index', compact('users', 'activeUsersCount'));
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->is_admin) {
            return back()->with('error', 'You cannot deactivate an admin account.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'Activated' : 'Deactivated';
        return back()->with('success', "User {$status} successfully!");
    }

        public function getActiveCount()
    {
        $count = User::where('is_admin', false)->where('is_active', 1)->count();
        return response()->json(['count' => $count]);
    }
}