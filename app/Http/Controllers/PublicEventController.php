<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Epreuve;

class PublicEventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('inscription', compact('events'));
    }

    /**
     * Template public pour événement avec design innovant (similaire à admin.template)
     */
    public function eventTemplate($eventId)
    {
        // Récupérer l'événement avec toutes ses relations
        $event = Event::with(['epreuves.inscriptions', 'sponsors', 'arbitres'])->findOrFail($eventId);

        // Calculer les statistiques
        $epreuves = $event->epreuves;
        $totalInscriptions = $epreuves->sum(function($epreuve) {
            return $epreuve->inscriptions ? $epreuve->inscriptions->count() : 0;
        });
        $sponsors = $event->sponsors;
        $arbitres = $event->arbitres;

        return view('public.event-template', compact('event', 'epreuves', 'totalInscriptions', 'sponsors', 'arbitres'));
    }

    public function inscription()
{
    // Logic for handling the inscription
    return view('inscription'); // Replace 'inscription' with the appropriate view
}


public function showEpreuves($eventId)
{

    // Find the event by ID


    $event = Event::findOrFail($eventId);

    // Retrieve all the related epreuves for the event if needed
    $epreuves = Epreuve::where('evenement_id', $eventId)->get(); // Example, adjust as needed

    // Return the view with the event data and related epreuves
    return view('inscriptionx', compact('event', 'epreuves'));
}





    public function showInscriptionOptions($eventId, $epreuveId)
    {
        $event = Event::findOrFail($eventId);  // Fetch the event using the event ID
        $epreuve = Epreuve::findOrFail($epreuveId);  // Fetch the epreuve using the epreuve ID

        return view('options', compact('event', 'epreuve'));  // Pass both variables to the view
    }

}
