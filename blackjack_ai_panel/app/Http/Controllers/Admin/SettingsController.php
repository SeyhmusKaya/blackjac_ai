<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'openai_api_key' => 'nullable|string',
        ]);

        Setting::set('openai_api_key', $request->input('openai_api_key'));

        return redirect()->route('admin.settings.index')->with('success', 'Ayarlar güncellendi!');
    }
}
