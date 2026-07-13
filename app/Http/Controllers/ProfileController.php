<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index', [
            'user' => auth()->user(),
        ]);
    }

    public function settings()
    {
        return view('profile.settings', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'company_name' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('local')->delete($user->profile_photo_path);
            }

            $validated['profile_photo_path'] = $request->file('profile_photo')->store('profile-photos/' . $user->id, 'local');
        }

        unset($validated['profile_photo']);

        $user->update($validated);

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.settings')->with('success', 'Password updated successfully.');
    }

    public function updatePreferences(Request $request)
    {
        $user = auth()->user();

        $user->update([
            'email_notifications' => $request->boolean('email_notifications'),
            'project_update_notifications' => $request->boolean('project_update_notifications'),
            'billing_notifications' => $request->boolean('billing_notifications'),
            'dark_mode' => $request->boolean('dark_mode'),
        ]);

        return redirect()->route('profile.settings')->with('success', 'Account settings updated successfully.');
    }

    public function photo(\App\Models\User $user)
    {
        abort_unless(Auth::check(), 403);
        abort_unless(Auth::id() === $user->id || Auth::user()->hasRole(\App\Models\User::ROLE_ADMIN), 403);
        abort_unless($user->profile_photo_path && Storage::disk('local')->exists($user->profile_photo_path), 404);

        return response()->file(Storage::disk('local')->path($user->profile_photo_path), [
            'Content-Type' => 'image/' . pathinfo($user->profile_photo_path, PATHINFO_EXTENSION),
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}
