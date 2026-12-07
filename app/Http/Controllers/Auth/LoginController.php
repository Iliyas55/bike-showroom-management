<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ShowroomSetting;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (request()->query('msg') == 'enquiry') {
            session()->flash('error', 'You must login to send an enquiry.');
        } elseif (request()->query('msg') == 'wishlist') {
            session()->flash('error', 'You must login to add to wishlist.');
        } elseif (request()->query('msg') == 'sell') {
            session()->flash('error', 'You must login to sell your bike.');
        } elseif (session('url.intended')) {
            session()->flash('error', 'You must login to continue.');
        }

        $setting = ShowroomSetting::getSetting();
        return view('auth.login', compact('setting'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (!$user->isActive()) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is deactivated By Admin. Please contact the showroom.']);
            }

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
            }

            return redirect()->route('home')->with('success', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}