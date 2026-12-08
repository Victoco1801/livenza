<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{

    public function index()
    {
        $query = Client::query();

        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $clients = $query->latest()->get();

        return view('clients.index', compact('clients'));
    }

     
    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:clients,email',
            'phone' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'id_type' => 'required|in:venezolano,extranjero,pasaporte,otros',
            'id_number' => 'required|string|max:255',
            'client_type' => 'required|in:buyer,tenant,both',
            'notes' => 'nullable|string',
        ]);

        Client::create($validated + ['user_id' => Auth::id()]);

        return redirect()->route('clients.index')->with('success', 'Cliente registrado.');
    }

    public function edit(Client $client)
    {
        $this->authorizeClientAccess($client);

        return view('clients.edit', compact('client'));
    }

    public function show(Client $client)
    {
        $this->authorizeClientAccess($client);

        $client->load(['agent', 'transactions.property']);

        return view('clients.show', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $this->authorizeClientAccess($client);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('clients', 'email')->ignore($client->id)],
            'phone' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'id_type' => 'required|in:venezolano,extranjero,pasaporte,otros',
            'id_number' => 'required|string|max:255',
            'client_type' => 'required|in:buyer,tenant,both',
            'notes' => 'nullable|string',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')->with('success', 'Datos actualizados.');
    }

    public function destroy(Client $client)
    {
        $this->authorizeClientAccess($client);

        if ($client->transactions()->exists()) {
            return redirect()->route('clients.index')->with('error', 'No se puede eliminar este cliente porque tiene transacciones asociadas.');
        }

        $client->forceDelete();

        return redirect()->route('clients.index')->with('success', 'Cliente eliminado permanentemente.');
    }

    private function authorizeClientAccess(Client $client): void
    {
        if (Auth::user()->role !== 'admin' && $client->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para gestionar este cliente.');
        }
    }
}