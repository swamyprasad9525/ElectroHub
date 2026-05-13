<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name'     => 'required|string|max:191',
            'site_email'    => 'nullable|email',
            'site_phone'    => 'nullable|string|max:20',
            'tax_rate'      => 'nullable|numeric|min:0|max:100',
            'shipping_charge' => 'nullable|numeric|min:0',
            'free_shipping_above' => 'nullable|numeric|min:0',
            'site_logo'     => 'nullable|image|max:2048',
        ]);

        $keys = [
            'site_name', 'site_email', 'site_phone',
            'tax_rate', 'shipping_charge', 'free_shipping_above',
            'address', 'maintenance_mode',
        ];

        foreach ($keys as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        if ($request->hasFile('site_logo')) {
            $oldLogo = Setting::get('site_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('site_logo')->store('settings', 'public');
            Setting::set('site_logo', $path);
        }

        \Illuminate\Support\Facades\Cache::forget('site_settings');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings saved successfully.');
    }
}
