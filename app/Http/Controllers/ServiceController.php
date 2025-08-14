<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\CategorieService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // Récupérer tous les services avec leur groupe et leur durée associés
        $services = Service::with(['categorieService'])->paginate(10); // 10 services par page

        // Passer les services à la vue
        return view('services.index', [
            'services' => $services
        ]);
    }
    public function create()
    {
        $categories = CategorieService::all();
        
        return view('services.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // Valider les données avant d'essayer d'enregistrer le service
        $request->validate([
            'nomS' => 'required|string|max:255',
            'idCatServ' => 'required|exists:categorie_services,idCatServ',
            'prix' => 'required|numeric',
            'color' => 'required|string|max:7', // Si vous utilisez des codes couleur comme #FF0000
            'heure' => 'required|integer|min:0', // Validation pour heures
            'minutes' => 'required|integer|min:0|max:59' // Validation pour minutes
    ]);
        try{
            $service =new Service([
            "nomS" => $request->input('nomS'),
            'idCatServ' => $request->input('idCatServ'),
            'prix' => $request->input('prix'),
            'color' => $request->input('color'),
            'heure' => $request->input('heure'), // Ajouter heures
            'minutes' => $request->input('minutes') // Ajouter minutes
            ]);

            $service->save();

            return redirect()->route('services.index')->with('success', 'Service created successfully!');

        }catch(\Exception $e ){
            
            Log::error('Service creation failed: ' . $e->getMessage());

            return redirect()->route('services.create')->with('fail', 'Service creation failed! Error: ' . $e->getMessage());

        }
        

    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
        // Chargement de la catégorie de service associée
        $categorieService = $service->categorieService; // Cela suppose que vous avez une relation définie dans le modèle Service

        // Passer le service et sa catégorie à la vue
        return view('services.show', compact('service', 'categorieService'));
        }

    /**
     * Update the specified resource in storage.
     */
    public function edit(Service $service)
    {
        // Récupérer toutes les catégories de service
        $categories = CategorieService::all();
        return view('services.edit', compact('service', 'categories'));
    }
    public function update(Request $request, Service $service)
    {
        //
        $request->validate([
            'nomS' => 'required|string|max:255',
            'idCatServ' => 'required|exists:categorie_services,idCatServ', // Utiliser idCatServ comme clé étrangère
            'prix' => 'required|numeric',
            'color' => 'required|string|max:7',
            'heure' => 'required|integer|min:0', // Validation pour heures
            'minutes' => 'required|integer|min:0|max:59' // Validation pour minutes
        ]);

        $service->update($request->all());

        return redirect()->route('services.index')->with('success', 'Service mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        //
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service supprimé avec succès.');

    }
}
