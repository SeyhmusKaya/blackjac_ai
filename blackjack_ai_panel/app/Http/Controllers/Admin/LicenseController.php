<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\User;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function index(Request $request)
    {
        $query = License::with('user');

        if ($request->has('search') && $request->filled('search')) {
            $search = $request->input('search');
            $query->where('license_key', 'like', "%{$search}%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
        }

        $licenses = $query->latest()->paginate(10)->withQueryString();
        return view('admin.licenses.index', compact('licenses'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.licenses.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'license_key' => 'required|string|unique:licenses',
            'starts_at' => 'required|date',
            'expires_at' => 'required|date|after:starts_at',
            'status' => 'required|in:active,inactive,expired',
        ]);

        License::create($validated);

        return redirect()->route('admin.licenses.index')->with('success', 'Lisans oluşturuldu.');
    }

    public function edit(License $license)
    {
        $users = User::all();
        return view('admin.licenses.edit', compact('license', 'users'));
    }

    public function update(Request $request, License $license)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'license_key' => 'required|string|unique:licenses,license_key,' . $license->id,
            'starts_at' => 'required|date',
            'expires_at' => 'required|date|after:starts_at',
            'status' => 'required|in:active,inactive,expired',
        ]);

        $license->update($validated);

        return redirect()->route('admin.licenses.index')->with('success', 'Lisans güncellendi.');
    }

    public function destroy(License $license)
    {
        $license->delete();
        return redirect()->route('admin.licenses.index')->with('success', 'Lisans silindi.');
    }
}
