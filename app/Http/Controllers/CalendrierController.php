<?php

namespace App\Http\Controllers;
use App\Models\Service;
use App\Models\Personnel;
use App\Models\Client;
use App\Models\Calendrier;
use Illuminate\Http\Request;

class CalendrierController extends Controller
{
    public function index()
    {
        $rendezvous = Calendrier::all()->map(function($rendezvous) {
            return [
                'title' => $rendezvous->service->nomS, // Le nom du service
                'start' => $rendezvous->date_debut,
                'end' => $rendezvous->date_fin,
                'id' => $rendezvous->id,
            ];
        });
    
        return view('calendriers.calendar', compact('rendezvous'));
    }
    
    // Récupérer les rendez-vous depuis la base de données
    public function getEvents()
    {
        // Récupérer tous les rendez-vous avec les relations nécessaires (service et client)
        $rendezvous = Calendrier::with(['service', 'client'])->get();

        // Formatage des données pour FullCalendar
        $events = $rendezvous->map(function ($rendezvous) {
            return [
                'title' => $rendezvous->service->nomS, // Nom du service
                'start' => $rendezvous->date_debut->format('Y-m-d H:i:s'), // Date de début
                'end' => $rendezvous->date_fin->format('Y-m-d H:i:s'), // Date de fin
                'description' => $rendezvous->client->nom, // Nom du client
            ];
        });

        return response()->json($events);
    }

    // Afficher la vue du calendrier
    public function showCalendar()
    {
        return view('calendar');
    }
}


