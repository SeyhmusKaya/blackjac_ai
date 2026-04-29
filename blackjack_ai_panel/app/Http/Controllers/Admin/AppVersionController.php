<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppVersion;
use Illuminate\Http\Request;

class AppVersionController extends Controller
{
    public function index()
    {
        $versions = AppVersion::latest()->paginate(10);
        return view('admin.app-versions.index', compact('versions'));
    }

    public function create()
    {
        return view('admin.app-versions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'version_code' => 'required|string|unique:app_versions,version_code',
            'apk_file' => 'required|file|extensions:apk,zip,rar|max:512000', // 500MB max
            'release_notes' => 'nullable|string',
            'force_update' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('apk_file')) {
            // Validate filename matches standard if needed, or just store
            $path = $request->file('apk_file')->store('app-versions', 'public');
            $validated['file_path'] = $path;
        }

        // Checkbox handling
        $validated['force_update'] = $request->has('force_update');
        $validated['is_active'] = $request->has('is_active');

        AppVersion::create($validated);

        return redirect()->route('admin.app-versions.index')->with('success', 'Versiyon ve APK dosyası başarıyla yüklendi.');
    }

    public function edit(AppVersion $appVersion)
    {
        return view('admin.app-versions.edit', compact('appVersion'));
    }

    public function update(Request $request, AppVersion $appVersion)
    {
        $validated = $request->validate([
            'version_code' => 'required|string|unique:app_versions,version_code,' . $appVersion->id,
            'apk_file' => 'nullable|file|extensions:apk,zip,rar|max:512000',
            'release_notes' => 'nullable|string',
            'force_update' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('apk_file')) {
            // Delete old file if exists
            if ($appVersion->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($appVersion->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($appVersion->file_path);
            }
            $path = $request->file('apk_file')->store('app-versions', 'public');
            $validated['file_path'] = $path;
        }

        $validated['force_update'] = $request->has('force_update');
        $validated['is_active'] = $request->has('is_active');

        $appVersion->update($validated);

        return redirect()->route('admin.app-versions.index')->with('success', 'Versiyon güncellendi.');
    }

    public function destroy(AppVersion $appVersion)
    {
        if ($appVersion->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($appVersion->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($appVersion->file_path);
        }
        $appVersion->delete();
        return redirect()->route('admin.app-versions.index')->with('success', 'Versiyon silindi.');
    }
}
