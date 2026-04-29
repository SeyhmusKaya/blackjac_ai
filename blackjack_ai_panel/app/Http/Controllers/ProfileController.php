<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // Calculate Total Usage and Cost
        // Assuming gpt-5-mini avg cost: ~$1.00 per 1M tokens
        $totalTokens = $user->usageLogs()->sum('tokens');
        $totalCost = ($totalTokens / 1000000) * 1.00;
        $usageLogs = $user->usageLogs()->latest()->take(20)->get();

        return view('profile.edit', [
            'user' => $user,
            'totalTokens' => $totalTokens,
            'totalCost' => $totalCost,
            'usageLogs' => $usageLogs,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Reset user's device lock
     */
    public function resetDevice(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->device_id = null;
        $user->device_model = null;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'device-reset');
    }
}
