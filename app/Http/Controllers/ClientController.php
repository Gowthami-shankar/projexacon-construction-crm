<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        return view('pages.clients', compact('clients'));
    }

    public function create()
    {
        return view('pages.clients'); // Assume form is shown via JS/modal, or we can use dedicated view
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string'
        ]);

        $user = User::where('email', $validated['email'])->first();

        Client::create($validated + [
            'user_id' => $user?->id,
            'portal_access_status' => 'Active',
        ]);
        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        return view('pages.clients', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('pages.clients', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string'
        ]);

        $user = User::where('email', $validated['email'])->first();

        $client->update($validated + [
            'user_id' => $user?->id,
        ]);
        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}
