<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

use App\Models\AppVersion;

class HomeController extends Controller
{
    public function index()
    {
        $latestVersion = AppVersion::where('is_active', true)->latest()->first();
        return view('welcome', compact('latestVersion'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        if (auth()->check()) {
            $validated['user_id'] = auth()->id();
        }

        ContactMessage::create($validated);

        return back()->with('success', 'Mesajınız başarıyla gönderildi! En kısa sürede sizinle iletişime geçeceğiz.');
    }
}
