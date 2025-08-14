<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Récupérer tous les événements
    public function getEvents()
    {
        $bookings = Booking::all(); // Récupère tous les événements
        return response()->json($bookings); // Retourne les événements sous forme de JSON
    }

    // Ajouter un nouvel événement
    public function storeEvent(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'title' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Création d'un nouveau booking
        $booking = new Booking();
        $booking->title = $validated['title'];
        $booking->start_date = $validated['start_date'];
        $booking->end_date = $validated['end_date'];
        $booking->save(); // Sauvegarde l'événement dans la base de données

        // Retourne l'événement ajouté sous forme de JSON
        return response()->json([
            'id' => $booking->id,
            'title' => $booking->title,
            'start' => $booking->start_date,
            'end' => $booking->end_date
        ]);
    }
}
