<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Stats Cards
        $stats = [
            'total_users' => \App\Models\User::count(),
            'new_messages' => \App\Models\ContactMessage::where('status', 'new')->count(),
        ];

        // 2. Charts Data (Last 6 Months)
        $months = collect([]);
        for ($i = 5; $i >= 0; $i--) {
            $months->push(Carbon::now()->subMonths($i)->format('F Y'));
        }

        // Users per Month
        $usersData = \App\Models\User::select(
            DB::raw('count(id) as count'),
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month")
        )
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        // Licenses per Month
        $licensesData = \App\Models\License::select(
            DB::raw('count(id) as count'),
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month")
        )
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month');

        // Normalize Data for Chart.js
        $chartData = [
            'labels' => $months,
            'users' => [],
            'licenses' => [],
        ];

        foreach ($months as $index => $label) {
            $dateKey = Carbon::now()->subMonths(5 - $index)->format('Y-m');
            $usersCount = $usersData[$dateKey] ?? 0;
            $licensesCount = $licensesData[$dateKey] ?? 0;

            $chartData['users'][] = $usersCount;
            $chartData['licenses'][] = $licensesCount;

            // Avoid division by zero
            $rate = $usersCount > 0 ? ($licensesCount / $usersCount) * 100 : 0;
            $chartData['rates'][] = round($rate, 1);
        }

        // 3. Ratio (Users with at least one active license vs Total Users)
        $totalUsers = $stats['total_users'] > 0 ? $stats['total_users'] : 1;
        $usersWithLicense = \App\Models\License::where('status', 'active')->distinct('user_id')->count('user_id');

        $ratio = [
            'with_license' => $usersWithLicense,
            'without_license' => $stats['total_users'] - $usersWithLicense,
            'percentage' => round(($usersWithLicense / $totalUsers) * 100, 1)
        ];

        // 4. AI Usage Data (Last 7 Days)
        $aiUsage = \App\Models\UsageLog::select(
            DB::raw('count(id) as count'),
            DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d') as date")
        )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        $aiChartData = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $aiChartData['labels'][] = Carbon::parse($date)->format('d M');
            $aiChartData['data'][] = $aiUsage[$date] ?? 0;
        }

        return view('admin.dashboard', compact('stats', 'chartData', 'ratio', 'aiChartData'));
    }
}
