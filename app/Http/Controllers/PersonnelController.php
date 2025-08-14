<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use App\Models\Service;
use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $personnels = Personnel::with('service')->paginate(10); 
        return view('personnels.index', compact('personnels'));


    }
    public function create()
    {
        $services = Service::all();  // Récupérer tous les services
        return view('personnels.create', compact('services'));  // Passer les services à la vue
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // dd($request->all());

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'idService' => 'required|integer',
            'email' => 'required|email|unique:personnels',
            'telephone' => 'nullable|integer',
        ]);

        try {
            Personnel::create($request->all());
            return redirect()->route('personnels.index')->with('success', 'Personnel ajouté avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Erreur lors de l\'ajout du personnel : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Personnel $personnel)
    {
        return view('personnels.show', compact('personnel'));

    }
    public function edit(Personnel $personnel)
    {
        
        // Récupérer tous les services pour remplir le champ de sélection
        $services = Service::all();

        // Retourner la vue avec les données du personnel et des services
        return view('personnels.edit', compact('personnel', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personnel $personnel)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'idService' => 'required|integer|exists:services,idService',
            'email' => 'required|email|unique:personnels,email,' . $personnel->id_personnel,
            'telephone' => 'nullable|integer',
        ]);

            $personnel->update($request->all());
            return redirect()->route('personnels.index')->with('success', 'Personnel mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personnel $personnel)
    {
        $personnel->delete();
        return redirect()->route('personnels.index')->with('success', 'Personnel supprimé avec succès !');
    }
}
