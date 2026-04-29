<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search') && $request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:6'],
            'is_admin' => ['boolean'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'is_admin' => $request->boolean('is_admin'),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı başarıyla oluşturuldu.');
    }

    public function edit(User $user)
    {
        $licenses = $user->licenses()->latest()->get();
        $usageLogs = $user->usageLogs()->latest()->take(100)->get();

        // Calculate Total Usage and Cost
        // Assuming gpt-5-mini avg cost: ~$1.00 per 1M tokens (blended input/output)
        $totalTokens = $user->usageLogs()->sum('tokens');
        $totalCost = ($totalTokens / 1000000) * 1.00;

        return view('admin.users.edit', compact('user', 'licenses', 'usageLogs', 'totalTokens', 'totalCost'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', 'min:6'],
            'is_admin' => ['boolean'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_admin' => $request->boolean('is_admin'),
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı güncellendi.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı silindi.');
    }

    public function extendLicense(Request $request, User $user)
    {
        $request->validate([
            'months' => ['required', 'integer', 'in:1,2,3,6,9,12']
        ]);

        $license = $user->licenses()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest('expires_at')
            ->first();

        if (!$license) {
            $license = $user->licenses()->latest('created_at')->first();
        }

        if (!$license) {
            return back()->with('error', 'Kullanıcının uzatılacak bir lisansı bulunamadı.');
        }

        $startDate = $license->expires_at > now() ? $license->expires_at : now();
        $newExpiry = $startDate->copy()->addMonths((int) $request->months);

        $license->update([
            'expires_at' => $newExpiry,
            'status' => 'active'
        ]);

        return back()->with('success', "Lisans başarıyla {$request->months} ay uzatıldı. Yeni bitiş: " . $newExpiry->format('d.m.Y H:i'));
    }

    public function resetDevice(User $user)
    {
        $user->device_id = null;
        $user->device_model = null;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Cihaz sıfırlandı. Kullanıcı yeni cihazdan giriş yapabilir.');
    }
}
