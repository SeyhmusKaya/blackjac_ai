<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UsageLog;
use Illuminate\Http\Request;

class UsageLogController extends Controller
{
    public function index(Request $request)
    {
        $query = UsageLog::with('user');

        if ($request->has('search') && $request->filled('search')) {
            $search = $request->input('search');
            $query->where('action', 'like', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        $logs = $query->latest()->paginate(15)->withQueryString();
        return view('admin.usage-logs.index', compact('logs'));
    }
}
