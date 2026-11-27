<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShowroomSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = ShowroomSetting::getSetting();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = ShowroomSetting::getSetting();

        $validated = $request->validate([
            'showroom_name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'alternate_contact' => 'nullable|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'business_hours' => 'nullable|string',
            'address' => 'required|string',
            'google_maps_link' => 'nullable|url',
            'instagram_link' => 'nullable|url',
            'facebook_link' => 'nullable|url',
            'about_us' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        // Logo Upload Logic
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            // Store new logo
            $validated['logo'] = $request->file('logo')->store('showroom', 'public');
        }

        $setting->update($validated);

        return back()->with('success', 'Website settings updated successfully!');
    }
}