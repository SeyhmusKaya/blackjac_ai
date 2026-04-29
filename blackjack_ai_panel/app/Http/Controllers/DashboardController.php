<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();



        // Fetch active licenses
        $activeLicenses = $user->licenses()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->get();

        // Fetch usage usage stats
        $totalUsage = $user->usageLogs()->count();
        $recentusages = $user->usageLogs()->latest()->take(5)->get();

        return view('dashboard', compact('user', 'activeLicenses', 'totalUsage', 'recentusages'));
    }
}
