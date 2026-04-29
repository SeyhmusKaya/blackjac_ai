<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function check(Request $request)
    {
        $user = $request->user();

        $license = $user->licenses()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest('expires_at')
            ->first();

        if (!$license) {
            return response()->json([
                'has_license' => false,
                'message' => 'Aktif lisans bulunamadı.',
            ]);
        }

        return response()->json([
            'has_license' => true,
            'license' => $license, // Return full object so Flutter can parse id, starts_at, etc.
            'expires_at' => $license->expires_at,
            'days_remaining' => now()->diffInDays($license->expires_at, false),
            'license_key' => $license->license_key,
        ]);
    }

    public function logUsage(Request $request)
    {
        $request->validate([
            'tokens' => 'nullable|integer',
            'action' => 'required|string',
            'details' => 'nullable|string',
        ]);

        $user = $request->user();

        // Ensure user has active license before logging usage if strict mode required, 
        // but typically usage is logged regardless or controlled by the app logic.
        // We'll just log it.

        $user->usageLogs()->create([
            'tokens' => $request->tokens ?? 0,
            'action' => $request->action,
            'details' => $request->details,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kullanım kaydedildi.',
        ]);
    }
}
