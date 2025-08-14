<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Epreuve;
use App\Models\Inscription;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Paiement;
class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

// In your controller
public function index()
{
$user = Auth::user();

// 1. Get event counts per month
$events = Event::where('user_id', $user->id)
    ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
    ->groupBy('month')
    ->pluck('count', 'month')
    ->toArray();

// Ensure all months are covered
$eventCountsByMonth = array_fill(1, 12, 0);
foreach ($events as $month => $count) {
    $eventCountsByMonth[$month] = $count;
}

// 2. Get inscription counts per month
$eventIds = Event::where('user_id', $user->id)->pluck('id');
$epreuveIds = Epreuve::whereIn('evenement_id', $eventIds)->pluck('id');

$inscriptions = Inscription::whereIn('epreuve_id', $epreuveIds)
    ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
    ->groupBy('month')
    ->pluck('count', 'month')
    ->toArray();

$inscriptionCountsByMonth = array_fill(1, 12, 0);
foreach ($inscriptions as $month => $count) {
    $inscriptionCountsByMonth[$month] = $count;
}

return view('admin.home', [
    'eventCountsByMonth' => json_encode(array_values($eventCountsByMonth)),
    'inscriptionCountsByMonth' => json_encode(array_values($inscriptionCountsByMonth)),
]);
}






    public function template($event)
    {
        // Retrieve the event by its ID
        $evenements = Event::findOrFail($event);

        // Get all epreuves related to this event with inscription count
        $epreuves = Epreuve::where('evenement_id', $event)
            ->withCount('inscriptions')
            ->get();

        // Get total inscriptions for this event
        $totalInscriptions = \App\Models\Inscription::whereIn('epreuve_id', $epreuves->pluck('id'))->count();

        // Get sponsors for this event
        $sponsors = \App\Models\Sponsor::where('evenement_id', $event)->get();

        // Get arbitres for this event (users with role 'arbitre' assigned to this event)
        $arbitres = $evenements->arbitres;

        // You can now pass this event to the view
        return view('admin.event-dashboard', [
            'event' => $evenements,
            'epreuves' => $epreuves,
            'totalInscriptions' => $totalInscriptions,
            'sponsors' => $sponsors,
            'arbitres' => $arbitres
        ]);
    }

public function template1()
{
    $year = now()->year;

    // Get monthly payment stats
    $monthlyStats = Paiement::selectRaw('MONTH(date) as month, COUNT(*) as count, SUM(montant) as total')
        ->whereYear('date', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    $counts = array_fill(0, 12, 0);
    $totals = array_fill(0, 12, 0);

    foreach ($monthlyStats as $stat) {
        $index = $stat->month - 1;
        $counts[$index] = $stat->count;
        $totals[$index] = round($stat->total, 2);
    }

    // Count organisateurs
    $organisateurCount = \App\Models\User::where('role', 'organisateur')->count();

    return view('organisateur.home', compact('counts', 'totals', 'year', 'organisateurCount'));
}

    public function template2()
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'organisateur') {
            abort(403, 'Accès non autorisé.');
        }
        $year = now()->year;
        $monthlyStats = \App\Models\Paiement::selectRaw('MONTH(date) as month, COUNT(*) as count, SUM(montant) as total')
            ->whereYear('date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        $counts = array_fill(0, 12, 0);
        $totals = array_fill(0, 12, 0);
        foreach ($monthlyStats as $stat) {
            $index = $stat->month - 1;
            $counts[$index] = $stat->count;
            $totals[$index] = round($stat->total, 2);
        }
        $organisateurCount = \App\Models\User::where('role', 'organisateur')->count();
        // Ajout d'autres stats utiles pour le dashboard organisateur
        $myEvents = \App\Models\Event::where('user_id', $user->id)->get();
    $myInscriptions = \App\Models\Inscription::whereIn('epreuve_id', \App\Models\Epreuve::whereIn('evenement_id', $myEvents->pluck('id'))->pluck('id'))->count();
        $mySponsors = \App\Models\Sponsor::whereIn('evenement_id', $myEvents->pluck('id'))->count();
        return view('organisateur.template', compact('counts', 'totals', 'year', 'organisateurCount', 'myEvents', 'myInscriptions', 'mySponsors'));
    }

    /**
     * Affiche le dashboard pour un événement spécifique
     */
    public function eventDashboard($eventId)
    {
        try {
            $user = auth()->user();

            // Vérifier que l'utilisateur est organisateur
            if ($user->role !== 'organisateur') {
                abort(403, 'Accès non autorisé.');
            }

            // Récupérer l'événement avec ses relations
            $event = \App\Models\Event::with(['epreuves.inscriptions.paiements', 'sponsors'])
                ->where('id', $eventId)
                ->where('user_id', $user->id) // Vérifier que l'événement appartient à l'organisateur
                ->firstOrFail();

            // Calculer les statistiques de l'événement
            $stats = [
                'total_inscriptions' => $event->epreuves ? $event->epreuves->sum(function($epreuve) {
                    return $epreuve->inscriptions ? $epreuve->inscriptions->count() : 0;
                }) : 0,
                'total_epreuves' => $event->epreuves ? $event->epreuves->count() : 0,
                'total_sponsors' => $event->sponsors ? $event->sponsors->count() : 0,
                'inscriptions_payees' => $event->epreuves ? $event->epreuves->sum(function($epreuve) {
                    if (!$epreuve->inscriptions) return 0;
                    return $epreuve->inscriptions->filter(function($inscription) {
                        return $inscription->paiements && $inscription->paiements->where('statut', 'completed')->count() > 0;
                    })->count();
                }) : 0,
                'revenus_total' => $event->epreuves ? $event->epreuves->sum(function($epreuve) {
                    if (!$epreuve->inscriptions) return 0;
                    return $epreuve->inscriptions->filter(function($inscription) {
                        return $inscription->paiements && $inscription->paiements->where('statut', 'completed')->count() > 0;
                    })->sum(function($inscription) {
                        return $inscription->epreuve ? $inscription->epreuve->tarif : 0;
                    });
                }) : 0
            ];

            // Statistiques par épreuve
            $epreuvesStats = $event->epreuves ? $event->epreuves->map(function($epreuve) {
                $inscriptionsCount = $epreuve->inscriptions ? $epreuve->inscriptions->count() : 0;
                $inscriptionsPayees = 0;

                if ($epreuve->inscriptions) {
                    $inscriptionsPayees = $epreuve->inscriptions->filter(function($inscription) {
                        return $inscription->paiements && $inscription->paiements->where('statut', 'completed')->count() > 0;
                    })->count();
                }

                return [
                    'id' => $epreuve->id,
                    'nom' => $epreuve->nom,
                    'date_debut' => $epreuve->date_debut,
                    'tarif' => $epreuve->tarif ?? 0,
                    'inscriptions_count' => $inscriptionsCount,
                    'inscriptions_payees' => $inscriptionsPayees,
                    'revenus' => $inscriptionsPayees * ($epreuve->tarif ?? 0)
                ];
            }) : collect();

            // Récupérer les événements de l'organisateur pour la sidebar
            $organisateurEvents = \App\Models\Event::where('user_id', $user->id)
                ->with('epreuves')
                ->orderBy('date', 'desc')
                ->get();

            return view('organisateur.event-dashboard', compact('event', 'stats', 'epreuvesStats', 'organisateurEvents'));

        } catch (\Exception $e) {
            return redirect()->route('organisateur.events.index')
                ->with('error', 'Événement non trouvé ou accès non autorisé.');
        }
    }

    public function userProfile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }


    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:users,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if it exists
            if ($user->photo && Storage::exists('public/' . $user->photo)) {
                Storage::delete('public/' . $user->photo);
            }

            // Store new photo and save path
            $path = $request->file('photo')->store('profile-photos', 'public');
           $user->photo = $path;

        }

        // Update other fields
        $user->nom = $request->input('nom', $user->nom);
        $user->prenom = $request->input('prenom', $user->prenom);
        $user->email = $request->input('email', $user->email);
        $user->telephone = $request->input('telephone', $user->telephone);

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }



            public function userProfile1()
    {
        $user = Auth::user();
        return view('organisateur.profile', compact('user'));
    }


        public function updateProfile1(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255|unique:users,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if it exists
            if ($user->photo && Storage::exists('public/' . $user->photo)) {
                Storage::delete('public/' . $user->photo);
            }

            // Store new photo and save path
            $path = $request->file('photo')->store('profile-photos', 'public');
           $user->photo = $path;

        }

        // Update other fields
        $user->nom = $request->input('nom', $user->nom);
        $user->prenom = $request->input('prenom', $user->prenom);
        $user->email = $request->input('email', $user->email);
        $user->telephone = $request->input('telephone', $user->telephone);

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Affiche le template organisateur avec un événement sélectionné (même système que l'admin)
     */
    public function organisateurTemplateWithEvent($eventId)
    {
        try {
            $user = auth()->user();

            // Vérifier que l'utilisateur est organisateur
            if ($user->role !== 'organisateur') {
                abort(403, 'Accès non autorisé.');
            }

            // Récupérer l'événement sélectionné
            $event = \App\Models\Event::with(['epreuves'])
                ->where('id', $eventId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Récupérer tous les événements de l'organisateur pour la sidebar
            $organisateurEvents = \App\Models\Event::where('user_id', $user->id)
                ->with('epreuves')
                ->orderBy('date', 'desc')
                ->get();

            return view('organisateur.template', compact('event', 'organisateurEvents'));

        } catch (\Exception $e) {
            return redirect()->route('organisateur.template')
                ->with('error', 'Événement non trouvé ou accès non autorisé.');
        }
    }

    /**
     * Template organisateur avec événement - IDENTIQUE au système admin
     */
    public function organisateurTemplate($event)
    {
        // Vérifier que l'utilisateur est organisateur
        $user = auth()->user();
        if ($user->role !== 'organisateur') {
            abort(403, 'Accès non autorisé.');
        }

        // Retrieve the event by its ID - MÊME LOGIQUE QUE L'ADMIN
        $evenements = Event::findOrFail($event);

        // Vérifier que l'événement appartient à l'organisateur
        if ($evenements->user_id !== $user->id) {
            abort(403, 'Accès non autorisé à cet événement.');
        }

        // Get all epreuves related to this event with inscription count - MÊME LOGIQUE QUE L'ADMIN
        $epreuves = Epreuve::where('evenement_id', $event)
            ->withCount('inscriptions')
            ->get();

        // Get total inscriptions for this event - MÊME LOGIQUE QUE L'ADMIN
        $totalInscriptions = \App\Models\Inscription::whereIn('epreuve_id', $epreuves->pluck('id'))->count();

        // Get sponsors for this event - MÊME LOGIQUE QUE L'ADMIN
        $sponsors = \App\Models\Sponsor::where('evenement_id', $event)->get();

        // Get arbitres for this event - MÊME LOGIQUE QUE L'ADMIN
        $arbitres = $evenements->arbitres;

        // Return organisateur dashboard with event data - IDENTIQUE À L'ADMIN
        return view('organisateur.event-dashboard-admin-style', [
            'event' => $evenements,
            'epreuves' => $epreuves,
            'totalInscriptions' => $totalInscriptions,
            'sponsors' => $sponsors,
            'arbitres' => $arbitres
        ]);
    }
}
