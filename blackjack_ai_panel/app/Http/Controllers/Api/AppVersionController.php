<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppVersion;
use Illuminate\Http\Request;

class AppVersionController extends Controller
{
    public function check(Request $request)
    {
        $latestVersion = AppVersion::where('is_active', true)
            ->latest('id')
            ->first();

        if (!$latestVersion) {
            return response()->json([
                'version' => '1.0.0',
                'force_update' => false,
                'download_url' => '',
                'message' => 'No versions found.',
            ]);
        }

        // Compare with client version if sent
        $clientVersion = $request->query('version');
        $isUpdateAvailable = $clientVersion && version_compare($clientVersion, $latestVersion->version_code, '<');

        return response()->json([
            'version' => $latestVersion->version_code,
            'force_update' => (bool) $latestVersion->force_update,
            'download_url' => $latestVersion->file_path ? asset('storage/' . $latestVersion->file_path) : '',
            'release_notes' => $latestVersion->release_notes,
            'update_available' => $isUpdateAvailable,
        ]);
    }
}
