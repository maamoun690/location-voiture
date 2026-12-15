<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::withCount('reservations')->latest()->get();
        return view('clients.index', compact('clients'));
    }

    public function lookup(Request $request)
    {
        $cin = strtoupper(preg_replace('/\s+/', '', (string) $request->query('cin')));
        $client = Client::parCin($cin)->withCount('reservations')->first();

        return response()->json($client ? [
            'found' => true,
            'nom' => $client->nom,
            'telephone' => $client->telephone,
            'reservations' => $client->reservations_count,
        ] : ['found' => false]);
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:30',
            'cin' => 'required|string|max:30|unique:clients,cin',
        ]);

        Client::create($data);

        return redirect()->route('clients.index')->with('success', "Client ajout\u{e9}.");
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:30',
            'cin' => ['required', 'string', 'max:30', Rule::unique('clients', 'cin')->ignore($client->id)],
        ]);

        $client->update($data);

        return redirect()->route('clients.index')->with('success', "Client modifi\u{e9}.");
    }

    public function destroy(Client $client)
    {
        if ($client->reservations()->exists()) {
            return back()->withErrors(['suppression' => "Impossible de supprimer : ce client a des r\u{e9}servations."]);
        }

        $client->delete();

        return redirect()->route('clients.index')->with('success', "Client supprim\u{e9}.");
    }
}