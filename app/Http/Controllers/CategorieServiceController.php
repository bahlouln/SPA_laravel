<?php

namespace App\Http\Controllers;

use App\Models\CategorieService;
use Illuminate\Http\Request;

class CategorieServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categorieServices = CategorieService::paginate(10); // 10 éléments par page
        return view('categorieService.index', compact('categorieServices'));
    }
    public function create()
    {
        return view('categorieService.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nomCat' => 'required|string|max:255',
        ]);

        CategorieService::create([
            'nomCat' => $request->input('nomCat'),
        ]);

        return redirect()->route('categorieService.index')->with('success', 'Catégorie ajouté avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CategorieService $categorieService)
    {
        //
        return view('categorieService.show', compact('categorieService'));

    }

    public function edit(CategorieService $categorieService)
    {
        return view('categorieService.edit', compact('categorieService'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategorieService $categorieService)
    {
        //
        $request->validate([
            'nomCat' => 'required|string|max:255',
        ]);

        $categorieService->update([
            'nomCat' => $request->input('nomCat'),
        ]);

        return redirect()->route('categorieService.index')->with('success', 'Catégorie mis à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategorieService $categorieService)
    {
        //
        
        $categorieService->delete();
        return redirect()->route('categorieService.index')->with('success', 'Catégorie supprimé avec succès!');
    }
}
