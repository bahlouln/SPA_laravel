<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Personnel;
use App\Models\Service;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    // Affichage des événements
    public function index()
    {
        $services = Service::all(); 
        $personnels=Personnel::all();
        
        $events = [];
        $bookings = Booking::all();

        // Formatage des événements pour le calendrier
        foreach ($bookings as $booking) {
            $color = null;

            // Attribution d'une couleur en fonction du titre
            if ($booking->title == 'another title') {
                $color = '#45187D';
            }

            if ($booking->title == 'test') {
                $color = '#D8BFD8';
            }

            // Ajout de l'événement formaté dans le tableau
            $events[] = [
                'id' => $booking->id,
                'title' => $booking->title,
                'start' => $booking->start_date,
                'end' => $booking->end_date,
                'color' => $color
            ];
        }

        return view('calendar.index', [
            'events' => $events, 
            'services' => $services, 
            'personnels' => $personnels
        ]);    }

    // Création d'un événement
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $booking = Booking::create([
            'title' => $request->title,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        $color = null;
        if ($booking->title == 'test') {
            $color = '#D8BFD8';
        }

        return response()->json([
            'id' => $booking->id,
            'start' => $booking->start_date,
            'end' => $booking->end_date,
            'title' => $booking->title,
            'color' => $color ?: '',
        ]);
    }

    // Mise à jour de l'événement
    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'error' => 'Unable to locate the event'
            ], 404);
        }

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $booking->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        return response()->json('Event updated');
    }

    // Suppression de l'événement
    public function destroy($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'error' => 'Unable to locate the event'
            ], 404);
        }

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully'
        ]);
    }
}
