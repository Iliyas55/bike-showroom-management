<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('customer.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Profile Details Update
        if ($request->has('update_profile')) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string',
            ]);

            $user->update($validated);

            return back()->with('success', 'Profile details updated successfully!');
        }

        // 2. Password Update
        if ($request->has('update_password')) {
            $request->validate([
                'current_password' => 'required|current_password',
                'new_password' => ['required', 'confirmed', Password::min(6)],
            ]);

            $user->update([
                'password' => Hash::make($request->new_password),
            ]);

            return back()->with('success', 'Password changed successfully!');
        }

        return back();
    }
}