<?php

namespace App\Http\Controllers;

use App\Models\AppVersion;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    /**
     * Download the latest active app version.
     */
    public function latest()
    {
        $latestVersion = AppVersion::where('is_active', true)
            ->latest()
            ->first();

        if (!$latestVersion || !$latestVersion->file_path || !Storage::disk('public')->exists($latestVersion->file_path)) {
            return redirect()->route('home')->with('error', 'İndirilebilir bir versiyon bulunamadı.');
        }

        // Increment download count logic could go here

        return Storage::disk('public')->download($latestVersion->file_path);
    }
}
