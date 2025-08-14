<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // Affiche la liste des clients
    public function index()
    {
        $clients = Client::paginate(10);
        return view('clients.index', compact('clients'));
    }

    // Affiche le formulaire de création d'un client
    public function create()
    {
        return view('clients.create');
    }

    // Stocke un nouveau client
    public function store(Request $request)
    {
        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string',
            'email' => 'required|email|unique:clients,email',
            'genre' => 'required|string|max:10',
            'adresse' => 'required|string|max:255',
        ]);

        Client::create($request->all());
        return redirect()->route('clients.index')->with('success', 'Client créé avec succès !');
    }

    // Affiche les détails d'un client
    public function show(Client $client)
    {
        
        return view('clients.show', compact('client'));
    }

    // Affiche le formulaire d'édition d'un client
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    // Met à jour un client
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string',
            'email' => 'required|email|unique:clients,email'.$client->idClient,
            'genre' => 'required|string|max:10',
            'adresse' => 'required|string|max:255',
        ]);

        $client->update($request->all());
        return redirect()->route('clients.index')->with('success', 'Client mis à jour avec succès !');
    }

    // Supprime un client
    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé avec succès !');
    }
}
