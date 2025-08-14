<?php
namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Epreuve;
use App\Models\Inscription;
use App\Models\Sponsor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class EventController extends Controller
{
/**
     * Affiche la liste des événements avec filtres et pagination
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $search = $request->input('search');
            $status = $request->input('status');
            $type = $request->input('type');
            $sortBy = $request->input('sort_by', 'date');
            $sortOrder = $request->input('sort_order', 'desc');

            // Construction de la requête de base
            $query = Event::with(['organisateur', 'epreuves', 'sponsors'])
                ->withCount(['epreuves', 'sponsors']);

            // Filtrage par permissions utilisateur
            if ($user->role !== 'admin') {
                $query->where('user_id', $user->id);
            }

            // Filtres de recherche
            if ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nom', 'like', "%{$search}%")
                             ->orWhere('ville', 'like', "%{$search}%")
                             ->orWhere('type', 'like', "%{$search}%")
                             ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Filtre par statut (à venir, en cours, terminé)
            if ($status) {
                $now = now();
                switch ($status) {
                    case 'upcoming':
                        $query->where('date', '>', $now);
                        break;
                    case 'ongoing':
                        $query->whereDate('date', '=', $now->toDateString());
                        break;
                    case 'past':
                        $query->where('date', '<', $now);
                        break;
                }
            }

            // Filtre par type
            if ($type) {
                $query->where('type', $type);
            }

            // Tri
            $allowedSorts = ['nom', 'date', 'ville', 'type', 'created_at'];
            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder);
            }

            $evenements = $query->paginate(12)->withQueryString();

            // Récupérer les types disponibles pour le filtre
            $types = Event::distinct()->pluck('type')->filter()->sort();

            return view('admin.event.index', compact('evenements', 'types', 'search', 'status', 'type', 'sortBy', 'sortOrder'));

        } catch (\Exception $e) {
            Log::error('Error in EventController index', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement des événements.');
        }
    }




      // Show events on the client side
      public function showClientEvents()
      {
          // Get all events for client display (public side)
          $evenements = Event::all(); // You can also add filters or sorting here if needed
          return view('inscription', compact('evenements')); // Client-side view for events

      }
      public function showClientEvents1()
      {
          // Get all events for client display (public side) with organisateur relationship
          $evenements = Event::with('organisateur')
              ->orderBy('date', 'asc')
              ->get();
          return view('calender', compact('evenements')); // Client-side view for events

      }

    /**
     * Affiche le formulaire de création d'événement
     */
    public function create()
    {
        try {
            // Vérifier les permissions
            $user = Auth::user();
            if (!in_array($user->role, ['admin', 'organisateur'])) {
                abort(403, 'Vous n\'avez pas l\'autorisation de créer des événements.');
            }

            // Données pour le formulaire
            $types = ['Marathon', 'Semi-marathon', 'Course à pied', 'Cyclisme', 'Triathlon', 'Natation', 'Autre'];
            $pays = ['Tunisie', 'France', 'Maroc', 'Algérie', 'Autre'];

            return view('admin.event.create', compact('types', 'pays'));

        } catch (\Exception $e) {
            Log::error('Error in EventController create', ['error' => $e->getMessage()]);
            return redirect()->route('admin.event.index')->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Enregistre un nouvel événement
     */
    public function store(Request $request)
    {
        try {
            // Vérifier les permissions
            $user = Auth::user();
            if (!in_array($user->role, ['admin', 'organisateur'])) {
                abort(403, 'Vous n\'avez pas l\'autorisation de créer des événements.');
            }

            Log::info('EventController store called', ['user_id' => $user->id]);

            // Validation robuste
            $validated = $request->validate([
                'nom' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('evenements', 'nom')->where(function ($query) use ($user) {
                        return $user->role !== 'admin' ? $query->where('user_id', $user->id) : $query;
                    })
                ],
                'pays' => 'required|string|max:100',
                'ville' => 'required|string|max:100',
                'adresse' => 'nullable|string|max:500',
                'date' => 'required|date|after:today',
                'image_couverture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'type' => 'required|string|max:100',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'email' => 'required|email|max:255',
                'site_web' => 'nullable|url|max:255',
                'tel' => 'required|string|max:20',
                'facebook' => 'nullable|url|max:255',
                'instagram' => 'nullable|url|max:255',
                'youtube' => 'nullable|url|max:255',
                'description' => 'required|string|min:10',
                'reglement' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
                // Validation des épreuves
                'epreuves' => 'nullable|array',
                'epreuves.*.nom' => 'required_with:epreuves|string|max:255',
                'epreuves.*.tarif' => 'required_with:epreuves|numeric|min:0',
                'epreuves.*.genre' => 'required_with:epreuves|in:male,female,mixte',
                'epreuves.*.date_debut' => 'required_with:epreuves|date',
                'epreuves.*.date_fin' => 'required_with:epreuves|date|after_or_equal:epreuves.*.date_debut',
                'epreuves.*.inscription_date_debut' => 'required_with:epreuves|date|before:epreuves.*.date_debut',
                'epreuves.*.inscription_date_fin' => 'required_with:epreuves|date|after:epreuves.*.inscription_date_debut|before:epreuves.*.date_debut',
            ], [
                'nom.unique' => 'Un événement avec ce nom existe déjà.',
                'date.after' => 'La date de l\'événement doit être dans le futur.',
                'image_couverture.max' => 'L\'image de couverture ne doit pas dépasser 2MB.',
                'image_profile.max' => 'L\'image de profil ne doit pas dépasser 2MB.',
                'reglement.max' => 'Le fichier de règlement ne doit pas dépasser 5MB.',
                'description.min' => 'La description doit contenir au moins 10 caractères.',
            ]);

            DB::beginTransaction();

            // Gestion des fichiers avec noms uniques
            if ($request->hasFile('image_couverture')) {
                $validated['image_couverture'] = $request->file('image_couverture')
                    ->store('events/covers/' . date('Y/m'), 'public');
            }

            if ($request->hasFile('image_profile')) {
                $validated['image_profile'] = $request->file('image_profile')
                    ->store('events/profiles/' . date('Y/m'), 'public');
            }

            if ($request->hasFile('reglement')) {
                $validated['reglement'] = $request->file('reglement')
                    ->store('events/reglements/' . date('Y/m'), 'public');
            }

            // Ajouter l'ID de l'utilisateur
            $validated['user_id'] = $user->id;

            // Créer l'événement
            $event = Event::create($validated);
            Log::info('Event created successfully', ['event_id' => $event->id, 'user_id' => $user->id]);

            // Traiter les épreuves si présentes
            $epreuvesCreated = 0;
            if ($request->has('epreuves') && is_array($request->input('epreuves'))) {
                foreach ($request->input('epreuves') as $index => $epreuveData) {
                    if (!empty($epreuveData['nom'])) {
                        $epreuve = Epreuve::create([
                            'evenement_id' => $event->id,
                            'nom' => $epreuveData['nom'],
                            'tarif' => (float)$epreuveData['tarif'],
                            'genre' => $epreuveData['genre'],
                            'date_debut' => $epreuveData['date_debut'],
                            'date_fin' => $epreuveData['date_fin'],
                            'inscription_date_debut' => $epreuveData['inscription_date_debut'],
                            'inscription_date_fin' => $epreuveData['inscription_date_fin'],
                            'publier_resultat' => isset($epreuveData['publier_resultat']) && $epreuveData['publier_resultat'] == '1',
                        ]);
                        $epreuvesCreated++;
                        Log::info('Epreuve created successfully', ['epreuve_id' => $epreuve->id]);
                    }
                }
            }

            DB::commit();

            $message = "Événement créé avec succès";
            if ($epreuvesCreated > 0) {
                $message .= " avec {$epreuvesCreated} épreuve(s)";
            }

            return redirect()->route('admin.event.show', $event->id)->with('success', $message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in EventController store', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la création de l\'événement.')->withInput();
        }
    }
    /**
     * Affiche les détails d'un événement
     */
    public function show(Event $event)
    {
        try {
            // Vérifier les permissions
            $user = Auth::user();
            if ($user->role !== 'admin' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de voir cet événement.');
            }

            // Charger toutes les relations nécessaires avec compteurs
            $event->load([
                'organisateur',
                'sponsors',
                'epreuves' => function($query) {
                    $query->withCount('inscriptions')->orderBy('date_debut');
                },
                'epreuves.inscriptions' => function($query) {
                    $query->orderBy('created_at', 'desc');
                },
                'arbitres'
            ]);

            // Statistiques de l'événement
            $stats = [
                'total_inscriptions' => $event->epreuves->sum('inscriptions_count'),
                'total_epreuves' => $event->epreuves->count(),
                'total_sponsors' => $event->sponsors->count(),
                'total_arbitres' => $event->arbitres->count(),
                'revenue_potential' => $event->epreuves->sum(function($epreuve) {
                    return $epreuve->tarif * $epreuve->inscriptions_count;
                }),
            ];

            // Inscriptions récentes (dernières 10)
            $recentInscriptions = Inscription::whereIn('epreuve_id', $event->epreuves->pluck('id'))
                ->with(['epreuve'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return view('admin.event.show', compact('event', 'stats', 'recentInscriptions'));

        } catch (\Exception $e) {
            Log::error('Error in EventController show', ['event_id' => $event->id, 'error' => $e->getMessage()]);
            return redirect()->route('admin.event.index')->with('error', 'Une erreur est survenue lors du chargement de l\'événement.');
        }
    }


    /**
     * Affiche le formulaire d'édition d'un événement
     */
    public function edit(Event $event)
    {
        try {
            // Vérifier les permissions
            $user = Auth::user();
            if ($user->role !== 'admin' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de modifier cet événement.');
            }

            // Charger les épreuves existantes
            $epreuves = $event->epreuves()->orderBy('date_debut')->get();

            // Données pour le formulaire
            $types = ['Marathon', 'Semi-marathon', 'Course à pied', 'Cyclisme', 'Triathlon', 'Natation', 'Autre'];
            $pays = ['Tunisie', 'France', 'Maroc', 'Algérie', 'Autre'];

            return view('admin.event.edit', compact('event', 'epreuves', 'types', 'pays'));

        } catch (\Exception $e) {
            Log::error('Error in EventController edit', ['event_id' => $event->id, 'error' => $e->getMessage()]);
            return redirect()->route('admin.event.index')->with('error', 'Une erreur est survenue lors du chargement du formulaire d\'édition.');
        }
    }



    /**
     * Met à jour un événement
     */
    public function update(Request $request, Event $event)
    {
        try {
            // Vérifier les permissions
            $user = Auth::user();
            if ($user->role !== 'admin' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de modifier cet événement.');
            }

            // Validation robuste
            $validated = $request->validate([
                'nom' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('evenements', 'nom')->ignore($event->id)->where(function ($query) use ($user) {
                        return $user->role !== 'admin' ? $query->where('user_id', $user->id) : $query;
                    })
                ],
                'pays' => 'required|string|max:100',
                'ville' => 'required|string|max:100',
                'adresse' => 'nullable|string|max:500',
                'date' => 'required|date',
                'image_couverture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'type' => 'required|string|max:100',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'email' => 'required|email|max:255',
                'site_web' => 'nullable|url|max:255',
                'tel' => 'required|string|max:20',
                'facebook' => 'nullable|url|max:255',
                'instagram' => 'nullable|url|max:255',
                'youtube' => 'nullable|url|max:255',
                'description' => 'required|string|min:10',
                'reglement' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            ], [
                'nom.unique' => 'Un événement avec ce nom existe déjà.',
                'image_couverture.max' => 'L\'image de couverture ne doit pas dépasser 2MB.',
                'image_profile.max' => 'L\'image de profil ne doit pas dépasser 2MB.',
                'reglement.max' => 'Le fichier de règlement ne doit pas dépasser 5MB.',
                'description.min' => 'La description doit contenir au moins 10 caractères.',
            ]);

            DB::beginTransaction();

            // Gestion des fichiers avec suppression des anciens
            if ($request->hasFile('image_couverture')) {
                // Supprimer l'ancienne image
                if ($event->image_couverture && Storage::disk('public')->exists($event->image_couverture)) {
                    Storage::disk('public')->delete($event->image_couverture);
                }
                $validated['image_couverture'] = $request->file('image_couverture')
                    ->store('events/covers/' . date('Y/m'), 'public');
            }

            if ($request->hasFile('image_profile')) {
                // Supprimer l'ancienne image
                if ($event->image_profile && Storage::disk('public')->exists($event->image_profile)) {
                    Storage::disk('public')->delete($event->image_profile);
                }
                $validated['image_profile'] = $request->file('image_profile')
                    ->store('events/profiles/' . date('Y/m'), 'public');
            }

            if ($request->hasFile('reglement')) {
                // Supprimer l'ancien fichier
                if ($event->reglement && Storage::disk('public')->exists($event->reglement)) {
                    Storage::disk('public')->delete($event->reglement);
                }
                $validated['reglement'] = $request->file('reglement')
                    ->store('events/reglements/' . date('Y/m'), 'public');
            }

            // Mettre à jour l'événement
            $event->update($validated);

            DB::commit();

            Log::info('Event updated successfully', ['event_id' => $event->id, 'user_id' => $user->id]);

            return redirect()->route('admin.event.show', $event->id)->with('success', 'Événement mis à jour avec succès');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in EventController update', ['event_id' => $event->id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la mise à jour de l\'événement.')->withInput();
        }
    }

    /**
     * Supprime un événement
     */
    public function destroy(Event $event)
    {
        try {
            // Vérifier les permissions
            $user = Auth::user();
            if ($user->role !== 'admin' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de supprimer cet événement.');
            }

            // Vérifier s'il y a des inscriptions
            $totalInscriptions = Inscription::whereIn('epreuve_id', $event->epreuves->pluck('id'))->count();
            if ($totalInscriptions > 0) {
                return redirect()->back()->with('error', 'Impossible de supprimer cet événement car il contient des inscriptions.');
            }

            DB::beginTransaction();

            // Supprimer les fichiers associés
            if ($event->image_couverture && Storage::disk('public')->exists($event->image_couverture)) {
                Storage::disk('public')->delete($event->image_couverture);
            }
            if ($event->image_profile && Storage::disk('public')->exists($event->image_profile)) {
                Storage::disk('public')->delete($event->image_profile);
            }
            if ($event->reglement && Storage::disk('public')->exists($event->reglement)) {
                Storage::disk('public')->delete($event->reglement);
            }

            // Supprimer les sponsors associés
            foreach ($event->sponsors as $sponsor) {
                if ($sponsor->image && Storage::disk('public')->exists($sponsor->image)) {
                    Storage::disk('public')->delete($sponsor->image);
                }
            }

            // La suppression en cascade se chargera des épreuves, sponsors, etc.
            $eventName = $event->nom;
            $event->delete();

            DB::commit();

            Log::info('Event deleted successfully', ['event_id' => $event->id, 'event_name' => $eventName, 'user_id' => $user->id]);

            return redirect()->route('admin.event.index')->with('success', "L'événement \"{$eventName}\" a été supprimé avec succès");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in EventController destroy', ['event_id' => $event->id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la suppression de l\'événement.');
        }
    }
    public function showAssignedArbitres($eventId)
    {
        $event = Event::with('arbitres')->findOrFail($eventId);
        return view('admin.arbitre.arbitres', compact('event'));
    }

    /**
     * Affiche la liste des événements pour les organisateurs connectés
     */
    public function organisateurIndex(Request $request)
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est un organisateur
            if ($user->role !== 'organisateur') {
                abort(403, 'Accès refusé. Cette page est réservée aux organisateurs.');
            }

            $search = $request->input('search');
            $status = $request->input('status');
            $type = $request->input('type');
            $sortBy = $request->input('sort_by', 'date');
            $sortOrder = $request->input('sort_order', 'desc');

            // Construction de la requête - uniquement les événements de l'organisateur connecté
            $query = Event::with(['organisateur', 'epreuves', 'sponsors'])
                ->withCount(['epreuves', 'sponsors'])
                ->where('user_id', $user->id); // Filtrer par organisateur connecté

            // Filtres de recherche
            if ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nom', 'like', "%{$search}%")
                             ->orWhere('ville', 'like', "%{$search}%")
                             ->orWhere('type', 'like', "%{$search}%")
                             ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Filtre par statut
            if ($status) {
                $now = now();
                switch ($status) {
                    case 'upcoming':
                        $query->where('date', '>', $now);
                        break;
                    case 'ongoing':
                        $query->whereDate('date', '=', $now->toDateString());
                        break;
                    case 'past':
                        $query->where('date', '<', $now);
                        break;
                }
            }

            // Filtre par type
            if ($type) {
                $query->where('type', $type);
            }

            // Tri
            $allowedSorts = ['nom', 'date', 'ville', 'type', 'created_at'];
            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder);
            }

            $evenements = $query->paginate(12)->withQueryString();

            // Récupérer les types disponibles pour le filtre (uniquement pour cet organisateur)
            $types = Event::where('user_id', $user->id)->distinct()->pluck('type')->filter()->sort();

            return view('organisateur.events.index', compact('evenements', 'types', 'search', 'status', 'type', 'sortBy', 'sortOrder'));

        } catch (\Exception $e) {
            Log::error('Error in EventController organisateurIndex', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement des événements.');
        }
    }

    /**
     * Affiche le formulaire de création d'événement pour les organisateurs
     */
    public function organisateurCreate()
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est un organisateur
            if ($user->role !== 'organisateur') {
                abort(403, 'Accès refusé. Cette page est réservée aux organisateurs.');
            }

            // Données pour le formulaire
            $types = ['Marathon', 'Semi-marathon', 'Course à pied', 'Cyclisme', 'Triathlon', 'Natation', 'Autre'];
            $pays = ['Tunisie', 'France', 'Maroc', 'Algérie', 'Autre'];

            return view('organisateur.events.create', compact('types', 'pays'));

        } catch (\Exception $e) {
            Log::error('Error in EventController organisateurCreate', ['error' => $e->getMessage()]);
            return redirect()->route('organisateur.events.index')->with('error', 'Une erreur est survenue.');
        }
    }

}
