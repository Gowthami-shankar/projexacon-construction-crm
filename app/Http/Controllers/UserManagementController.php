<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();

        return view('pages.users.index', compact('users'));
    }

    public function create()
    {
        return view('pages.users.create', [
            'roles' => User::roles(),
            'statuses' => User::statuses(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $rawPassword = $data['password'];
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        $this->syncClientRecord($user);

        event(new \App\Events\UserCreated($user, $rawPassword));

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('pages.users.edit', [
            'user' => $user,
            'roles' => User::roles(),
            'statuses' => User::statuses(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user));

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($user->id === auth()->id() && $data['status'] !== User::STATUS_ACTIVE) {
            return back()->withInput()->with('error', 'You cannot deactivate your own admin account.');
        }

        $user->update($data);
        $this->syncClientRecord($user);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    private function rules(?User $user = null): array
    {
        $passwordRules = $user
            ? ['nullable', 'string', 'min:8', 'confirmed']
            : ['required', 'string', 'min:8', 'confirmed'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'password' => $passwordRules,
            'role' => ['required', Rule::in(User::roles())],
            'status' => ['required', Rule::in(User::statuses())],
        ];
    }

    private function syncClientRecord(User $user): void
    {
        $client = Client::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->first();

        if ($user->role !== User::ROLE_CLIENT) {
            if ($client) {
                $client->update(['portal_access_status' => User::STATUS_INACTIVE]);
            }

            return;
        }

        $client
            ? $client->update([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'portal_access_status' => $user->status,
            ])
            : Client::create([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'portal_access_status' => $user->status,
            ]);
    }
}
