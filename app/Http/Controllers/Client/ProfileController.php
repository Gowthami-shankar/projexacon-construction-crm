<?php

namespace App\Http\Controllers\Client;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends BaseClientController
{
    public function edit()
    {
        $client = $this->requireClient();

        return view('client.profile.edit', compact('client'));
    }

    public function settings()
    {
        $client = $this->requireClient();
        $user = Auth::user();

        return view('client.profile.settings', compact('client', 'user'));
    }

    public function update(Request $request)
    {
        $client = $this->requireClient();
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id), Rule::unique('clients', 'email')->ignore($client->id)],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $userPayload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'company_name' => $validated['company_name'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ];

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('local')->delete($user->profile_photo_path);
            }

            $userPayload['profile_photo_path'] = $request->file('profile_photo')->store('profile-photos/' . $user->id, 'local');
        }

        $user->update($userPayload);

        $client->update([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'company_name' => $validated['company_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        return redirect()->route('client.profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $this->requireClient();
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($validated['password'])]);

        return redirect()->route('client.settings')->with('success', 'Password updated successfully.');
    }

    public function updatePreferences(Request $request)
    {
        $this->requireClient();
        $user = Auth::user();

        $user->update([
            'email_notifications' => $request->boolean('email_notifications'),
            'project_update_notifications' => $request->boolean('project_update_notifications'),
            'billing_notifications' => $request->boolean('billing_notifications'),
            'dark_mode' => $request->boolean('dark_mode'),
        ]);

        return redirect()->route('client.settings')->with('success', 'Account settings updated successfully.');
    }
}
