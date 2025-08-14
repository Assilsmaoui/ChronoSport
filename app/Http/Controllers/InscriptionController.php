<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Inscription;
use App\Models\Epreuve;
use App\Models\Event;
use App\Models\FormConfiguration;
use App\Models\Paiement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class InscriptionController extends Controller
{

    /**
     * Affiche la liste des inscriptions pour un événement et une épreuve
     */
    public function index(Request $request, $eventId, $epreuveId = null)
    {
        try {
            $user = Auth::user();
            $event = Event::with('epreuves')->findOrFail($eventId);

            // Vérifier les permissions
            if ($user->role === 'organisateur' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de voir ces inscriptions.');
            }
            if ($user->role === 'arbitre' && !$user->events->contains($eventId)) {
                abort(403, 'Vous n\'avez pas l\'autorisation de voir ces inscriptions.');
            }

            // Construire la requête de base
            $query = Inscription::with(['epreuve'])
                ->whereHas('epreuve', function($q) use ($eventId) {
                    $q->where('evenement_id', $eventId);
                });

            // Filtrer par épreuve si spécifiée
            if ($epreuveId) {
                $query->where('epreuve_id', $epreuveId);
            }

            // Filtres de recherche
            $search = $request->input('search');
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('dossard', 'like', "%{$search}%");
                });
            }

            // Filtre par statut de paiement
            $paymentStatus = $request->input('payment_status');
            if ($paymentStatus) {
                if ($paymentStatus === 'paid') {
                    $query->whereHas('paiements', function($q) {
                        $q->where('statut', 'completed');
                    });
                } elseif ($paymentStatus === 'unpaid') {
                    $query->whereDoesntHave('paiements', function($q) {
                        $q->where('statut', 'completed');
                    });
                }
            }

            // Tri
            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $allowedSorts = ['nom', 'prenom', 'email', 'dossard', 'created_at'];
            if (in_array($sortBy, $allowedSorts)) {
                $query->orderBy($sortBy, $sortOrder);
            }

            $inscriptions = $query->paginate(20)->withQueryString();

            // Récupérer toutes les épreuves de l'événement
            $epreuves = $event->epreuves()->orderBy('date_debut')->get();

            // Statistiques
            $stats = [
                'total' => $inscriptions->total(),
                'paid' => Inscription::whereHas('epreuve', function($q) use ($eventId) {
                    $q->where('evenement_id', $eventId);
                })->whereHas('paiements', function($q) {
                    $q->where('statut', 'completed');
                })->count(),
                'unpaid' => Inscription::whereHas('epreuve', function($q) use ($eventId) {
                    $q->where('evenement_id', $eventId);
                })->whereDoesntHave('paiements', function($q) {
                    $q->where('statut', 'completed');
                })->count(),
            ];

            // Déterminer la vue selon le rôle
            if ($user->role === 'arbitre') {
                $viewName = 'arbitre.inscription.index';
            } elseif ($user->role === 'organisateur') {
                $viewName = 'organisateur.inscription.event-epreuve';
            } else {
                $viewName = 'admin.inscription.index';
            }

            return view($viewName, compact('inscriptions', 'event', 'epreuves', 'stats', 'search', 'paymentStatus', 'sortBy', 'sortOrder', 'epreuveId'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController index', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement des inscriptions.');
        }
    }
    /**
     * Affiche le formulaire d'inscription publique
     */
    public function create($eventId, $epreuveId)
    {
        try {
            $event = Event::findOrFail($eventId);
            $epreuve = Epreuve::findOrFail($epreuveId);

            // Vérifier que l'événement est ouvert aux inscriptions
            $now = Carbon::now();
            if ($now < $epreuve->inscription_date_debut || $now > $epreuve->inscription_date_fin) {
                return redirect()->back()->with('error', 'Les inscriptions pour cette épreuve ne sont pas ouvertes.');
            }

            return view('public.inscription-visiteur', compact('event', 'epreuve'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController create', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Affiche le formulaire d'ajout d'inscription pour l'admin/organisateur
     */
    public function adminCreate($eventId, $epreuveId)
    {
        try {
            $user = Auth::user();
            $event = Event::findOrFail($eventId);
            $epreuve = Epreuve::findOrFail($epreuveId);

            // Vérifier les permissions
            if ($user->role === 'organisateur' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation d\'ajouter des inscriptions à cet événement.');
            }

            $epreuves = $event->epreuves()->orderBy('date_debut')->get();

            return view('admin.inscription.create', compact('event', 'epreuve', 'epreuves'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController adminCreate', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Enregistre une nouvelle inscription (formulaire public)
     */
    public function store(Request $request)
    {
        try {
            // Récupérer l'épreuve et vérifier qu'elle existe
            $epreuve = Epreuve::findOrFail($request->epreuve_id);
            $event = $epreuve->evenement;

            // Vérifier que les inscriptions sont ouvertes
            $now = Carbon::now();
            if ($now < $epreuve->inscription_date_debut || $now > $epreuve->inscription_date_fin) {
                return redirect()->back()->with('error', 'Les inscriptions pour cette épreuve ne sont pas ouvertes.')->withInput();
            }

            // Récupérer la configuration du formulaire
            $formConfig = FormConfiguration::getConfigForEvent($event->id);

            // Construire les règles de validation dynamiquement
            $validationRules = [
                'epreuve_id' => 'required|exists:epreuves,id'
            ];

            foreach ($formConfig as $fieldName => $fieldSettings) {
                if ($fieldSettings['enabled']) {
                    $rules = [];

                    if ($fieldSettings['required']) {
                        $rules[] = 'required';
                    } else {
                        $rules[] = 'nullable';
                    }

                    // Ajouter les règles spécifiques selon le champ
                    switch ($fieldName) {
                        case 'nom':
                        case 'prenom':
                        case 'nationalite':
                        case 'club':
                            $rules[] = 'string|max:255';
                            break;
                        case 'email':
                            $rules[] = 'email|max:255|unique:inscriptions,email';
                            break;
                        case 'telephone':
                            $rules[] = 'string|max:20';
                            break;
                        case 'cin':
                            $rules[] = 'string|max:20|unique:inscriptions,cin';
                            break;
                        case 'date_naissance':
                            $rules[] = 'date|before:today';
                            break;
                        case 'genre':
                            $rules[] = 'string|in:Homme,Femme';
                            break;
                    }

                    $validationRules[$fieldName] = implode('|', $rules);
                }
            }

            $validated = $request->validate($validationRules, [
                'email.unique' => 'Cette adresse email est déjà utilisée pour une inscription.',
                'cin.unique' => 'Ce numéro CIN est déjà utilisé pour une inscription.',
                'date_naissance.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            ]);

            DB::beginTransaction();

            // Générer un dossard unique
            do {
                $dossard = random_int(10000, 99999);
            } while (Inscription::where('dossard', $dossard)->exists());

            // Préparer les données d'inscription
            $inscriptionData = [
                'epreuve_id' => $validated['epreuve_id'],
                'dossard' => $dossard,
            ];

            // Ajouter seulement les champs activés
            foreach ($formConfig as $fieldName => $fieldSettings) {
                if ($fieldSettings['enabled'] && isset($validated[$fieldName])) {
                    $inscriptionData[$fieldName] = $validated[$fieldName];
                }
            }


            $inscription = Inscription::create($inscriptionData);
            DB::commit();
            Log::info('Public inscription created', ['inscription_id' => $inscription->id, 'event_id' => $event->id]);

            return redirect()->back()->with('success', 'Inscription soumise avec succès ! Votre numéro de dossard est : ' . $dossard);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in InscriptionController store', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'inscription.')->withInput();
        }
    }

    /**
     * Enregistre une nouvelle inscription (formulaire admin)
     */
    public function adminStore(Request $request)
    {
        try {
            $user = Auth::user();
            $epreuve = Epreuve::findOrFail($request->epreuve_id);
            $event = $epreuve->evenement;

            // Vérifier les permissions
            if ($user->role === 'organisateur' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation d\'ajouter des inscriptions à cet événement.');
            }

            // Validation robuste
            $validated = $request->validate([
                'epreuve_id' => 'required|exists:epreuves,id',
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:inscriptions,email',
                'telephone' => 'required|string|max:20',
                'date_naissance' => 'required|date|before:today',
                'cin' => 'required|string|max:20|unique:inscriptions,cin',
                'genre' => 'required|string|in:Homme,Femme',
                'nationalite' => 'required|string|max:255',
                'club' => 'nullable|string|max:255',
                'dossard' => 'nullable|string|max:10|unique:inscriptions,dossard',
            ], [
                'email.unique' => 'Cette adresse email est déjà utilisée pour une inscription.',
                'cin.unique' => 'Ce numéro CIN est déjà utilisé pour une inscription.',
                'dossard.unique' => 'Ce numéro de dossard est déjà utilisé.',
                'date_naissance.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            ]);

            DB::beginTransaction();

            // Générer un dossard si non fourni
            if (empty($validated['dossard'])) {
                do {
                    $dossard = random_int(10000, 99999);
                } while (Inscription::where('dossard', $dossard)->exists());
                $validated['dossard'] = $dossard;
            }

            $inscription = Inscription::create($validated);

            DB::commit();

            Log::info('Admin inscription created', [
                'inscription_id' => $inscription->id,
                'event_id' => $event->id,
                'created_by' => $user->id
            ]);

            return redirect()->route('inscriptions.index', ['event' => $event->id, 'epreuve' => $epreuve->id])
                           ->with('success', 'Inscription ajoutée avec succès ! Dossard : ' . $validated['dossard']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in InscriptionController adminStore', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'ajout de l\'inscription.')->withInput();
        }
    }

    /**
     * Affiche le formulaire de modification d'inscription
     */
    public function adminEdit($eventId, $epreuveId, $inscriptionId)
    {
        try {
            $user = Auth::user();
            $event = Event::findOrFail($eventId);
            $epreuve = Epreuve::findOrFail($epreuveId);
            $inscription = Inscription::findOrFail($inscriptionId);

            // Vérifier les permissions
            if ($user->role === 'organisateur' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de modifier cette inscription.');
            }

            $epreuves = $event->epreuves()->orderBy('date_debut')->get();

            return view('admin.inscription.edit', compact('event', 'epreuve', 'inscription', 'epreuves'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController adminEdit', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Met à jour une inscription
     */
    public function adminUpdate(Request $request, $eventId, $epreuveId, $inscriptionId)
    {
        try {
            $user = Auth::user();
            $event = Event::findOrFail($eventId);
            $inscription = Inscription::findOrFail($inscriptionId);

            // Vérifier les permissions
            if ($user->role === 'organisateur' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de modifier cette inscription.');
            }

            // Validation avec exclusion de l'inscription actuelle pour les champs uniques
            $validated = $request->validate([
                'epreuve_id' => 'required|exists:epreuves,id',
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('inscriptions', 'email')->ignore($inscription->id)
                ],
                'telephone' => 'required|string|max:20',
                'date_naissance' => 'required|date|before:today',
                'cin' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('inscriptions', 'cin')->ignore($inscription->id)
                ],
                'genre' => 'required|string|in:Homme,Femme',
                'nationalite' => 'required|string|max:255',
                'club' => 'nullable|string|max:255',
                'dossard' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('inscriptions', 'dossard')->ignore($inscription->id)
                ],
            ], [
                'email.unique' => 'Cette adresse email est déjà utilisée pour une autre inscription.',
                'cin.unique' => 'Ce numéro CIN est déjà utilisé pour une autre inscription.',
                'dossard.unique' => 'Ce numéro de dossard est déjà utilisé.',
                'date_naissance.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
            ]);

            DB::beginTransaction();

            $inscription->update($validated);

            DB::commit();

            Log::info('Inscription updated', [
                'inscription_id' => $inscription->id,
                'updated_by' => $user->id
            ]);

            return redirect()->route('inscriptions.index', ['event' => $eventId, 'epreuve' => $validated['epreuve_id']])
                           ->with('success', 'Inscription modifiée avec succès');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in InscriptionController adminUpdate', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la modification.')->withInput();
        }
    }

    /**
     * Supprime une inscription
     */
    public function adminDestroy($eventId, $epreuveId, $inscriptionId)
    {
        try {
            $user = Auth::user();
            $event = Event::findOrFail($eventId);
            $inscription = Inscription::findOrFail($inscriptionId);

            // Vérifier les permissions
            if ($user->role === 'organisateur' && $event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation de supprimer cette inscription.');
            }

            // Vérifier s'il y a des paiements associés
            $hasPaidPayments = $inscription->paiements()->where('statut', 'completed')->exists();
            if ($hasPaidPayments) {
                return redirect()->back()->with('error', 'Impossible de supprimer cette inscription car elle contient des paiements confirmés.');
            }

            DB::beginTransaction();

            $participantName = $inscription->nom . ' ' . $inscription->prenom;
            $dossard = $inscription->dossard;

            // Supprimer les paiements en attente
            $inscription->paiements()->where('statut', '!=', 'completed')->delete();

            $inscription->delete();

            DB::commit();

            Log::info('Inscription deleted', [
                'inscription_id' => $inscriptionId,
                'participant' => $participantName,
                'deleted_by' => $user->id
            ]);

            return redirect()->route('inscriptions.index', ['event' => $eventId, 'epreuve' => $epreuveId])
                           ->with('success', "Inscription de {$participantName} (dossard {$dossard}) supprimée avec succès");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in InscriptionController adminDestroy', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }


    /**
     * Affiche toutes les inscriptions pour l'admin avec recherche avancée
     */
    public function adminIndex(Request $request)
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est admin
            if ($user->role !== 'admin') {
                abort(403, 'Accès non autorisé.');
            }

            // Construire la requête avec filtres
            $query = Inscription::with(['epreuve.evenement']);

            // Filtre par événement
            if ($request->filled('event_id')) {
                $query->whereHas('epreuve.evenement', function($q) use ($request) {
                    $q->where('id', $request->event_id);
                });
            }

            // Filtre par épreuve
            if ($request->filled('epreuve_id')) {
                $query->where('epreuve_id', $request->epreuve_id);
            }

            // Filtre par genre
            if ($request->filled('genre')) {
                $query->where('genre', $request->genre);
            }

            // Recherche textuelle dans les champs spécifiques
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('nom', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('prenom', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('telephone', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('cin', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('club', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Recherche rapide (tous les champs)
            if ($request->filled('quick_search')) {
                $quickSearch = $request->quick_search;
                $query->where(function($q) use ($quickSearch) {
                    $q->where('nom', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('prenom', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('email', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('telephone', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('dossard', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('cin', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('club', 'LIKE', "%{$quickSearch}%")
                      ->orWhereHas('epreuve', function($subQ) use ($quickSearch) {
                          $subQ->where('nom', 'LIKE', "%{$quickSearch}%");
                      })
                      ->orWhereHas('epreuve.evenement', function($subQ) use ($quickSearch) {
                          $subQ->where('nom', 'LIKE', "%{$quickSearch}%");
                      });
                });
            }

            // Tri par date de création (plus récent en premier)
            $inscriptions = $query->orderBy('created_at', 'desc')->paginate(20);

            // Récupérer tous les événements et épreuves pour les filtres
            $events = Event::orderBy('nom')->get();
            $epreuves = Epreuve::with('evenement')->orderBy('nom')->get();

            // NE PAS passer $event pour que le modal reste en mode "choix libre"
            // Même si event_id est dans l'URL comme filtre, on veut le modal normal
            $modalMode = 'normal'; // Mode normal = choix libre
            return view('admin.inscription.all', compact('inscriptions', 'events', 'epreuves', 'modalMode'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController adminIndex', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Affiche toutes les inscriptions pour l'organisateur avec recherche avancée
     */
    public function organisateurIndex(Request $request)
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est organisateur
            if ($user->role !== 'organisateur') {
                abort(403, 'Accès non autorisé.');
            }

            // Récupérer les événements de l'organisateur
            $organisateurEvents = Event::where('user_id', $user->id)->with('epreuves')->get();

            if ($organisateurEvents->isEmpty()) {
                return redirect()->route('organisateur.events.create')
                    ->with('info', 'Vous devez d\'abord créer un événement pour voir les inscriptions.');
            }

            // Construire la requête avec filtres pour les événements de l'organisateur
            $query = Inscription::with(['epreuve.evenement'])
                ->whereHas('epreuve.evenement', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                });

            // Filtre par événement
            if ($request->filled('event_id')) {
                $query->whereHas('epreuve.evenement', function($q) use ($request) {
                    $q->where('id', $request->event_id);
                });
            }

            // Filtre par épreuve
            if ($request->filled('epreuve_id')) {
                $query->where('epreuve_id', $request->epreuve_id);
            }

            // Filtre par genre
            if ($request->filled('genre')) {
                $query->where('genre', $request->genre);
            }

            // Recherche textuelle dans les champs spécifiques
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('nom', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('prenom', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('telephone', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('cin', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('club', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Recherche rapide (tous les champs)
            if ($request->filled('quick_search')) {
                $quickSearch = $request->quick_search;
                $query->where(function($q) use ($quickSearch) {
                    $q->where('nom', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('prenom', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('email', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('telephone', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('dossard', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('cin', 'LIKE', "%{$quickSearch}%")
                      ->orWhere('club', 'LIKE', "%{$quickSearch}%")
                      ->orWhereHas('epreuve', function($subQ) use ($quickSearch) {
                          $subQ->where('nom', 'LIKE', "%{$quickSearch}%");
                      });
                });
            }

            // Tri par date de création (plus récent en premier)
            $inscriptions = $query->orderBy('created_at', 'desc')->paginate(20);

            // Récupérer les événements et épreuves de l'organisateur pour les filtres
            $events = $organisateurEvents;
            $epreuves = collect();
            foreach ($organisateurEvents as $event) {
                $epreuves = $epreuves->merge($event->epreuves);
            }

            return view('organisateur.inscription.index', compact('inscriptions', 'events', 'epreuves', 'organisateurEvents'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController organisateurIndex', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Affiche le formulaire d'ajout d'inscription pour l'organisateur
     */
    public function organisateurCreate($eventId, $epreuveId)
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est organisateur
            if ($user->role !== 'organisateur') {
                abort(403, 'Accès non autorisé.');
            }

            $event = Event::findOrFail($eventId);
            $epreuve = Epreuve::findOrFail($epreuveId);

            // Vérifier que l'événement appartient à l'organisateur
            if ($event->user_id !== $user->id) {
                abort(403, 'Vous n\'avez pas l\'autorisation d\'ajouter des inscriptions à cet événement.');
            }

            // Vérifier que l'épreuve appartient à l'événement
            if ($epreuve->evenement_id !== $event->id) {
                abort(404, 'Cette épreuve n\'appartient pas à cet événement.');
            }

            $epreuves = $event->epreuves()->orderBy('date_debut')->get();

            return view('organisateur.inscription.create', compact('event', 'epreuve', 'epreuves'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController organisateurCreate', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Ajouter une inscription directement (organisateur)
     */
    public function organisateurStoreDirect(Request $request)
    {
        try {
            $user = Auth::user();

            if ($user->role !== 'organisateur') {
                abort(403, 'Accès non autorisé.');
            }

            $validated = $request->validate([
                'epreuve_id' => 'required|exists:epreuves,id',
                'nom' => 'nullable|string|max:255',
                'prenom' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'telephone' => 'nullable|string|max:20',
                'date_naissance' => 'nullable|date|before:today',
                'cin' => 'nullable|string|max:20',
                'genre' => 'nullable|in:Homme,Femme',
                'nationalite' => 'nullable|string|max:100',
                'club' => 'nullable|string|max:255',
                'dossard' => 'nullable|integer|unique:inscriptions,dossard',
            ]);

            // Vérifier que l'épreuve appartient à un événement de l'organisateur
            $epreuve = Epreuve::with('evenement')->findOrFail($validated['epreuve_id']);
            if ($epreuve->evenement->user_id !== $user->id) {
                abort(403, 'Vous ne pouvez pas ajouter d\'inscriptions à cet événement.');
            }

            DB::beginTransaction();

            // Générer un dossard si non fourni
            if (empty($validated['dossard'])) {
                do {
                    $dossard = random_int(10000, 99999);
                } while (Inscription::where('dossard', $dossard)->exists());
                $validated['dossard'] = $dossard;
            }

            // Nettoyer les données vides
            $cleanedData = array_filter($validated, function($value) {
                return $value !== null && $value !== '';
            });

            // S'assurer que epreuve_id et dossard sont présents
            $cleanedData['epreuve_id'] = $validated['epreuve_id'];
            $cleanedData['dossard'] = $validated['dossard'];

            $inscription = Inscription::create($cleanedData);

            DB::commit();

            return redirect()->route('organisateur.inscriptions.index')->with('success', 'Inscription ajoutée avec succès.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            $errorMessages = [];
            foreach ($e->errors() as $field => $messages) {
                $errorMessages[] = $field . ': ' . implode(', ', $messages);
            }
            return redirect()->back()->with('error', 'Erreurs de validation: ' . implode(' | ', $errorMessages))->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in InscriptionController organisateurStoreDirect', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);
            return redirect()->back()->with('error', 'Erreur détaillée: ' . $e->getMessage());
        }
    }

    /**
     * Modifier une inscription directement (organisateur)
     */
    public function organisateurUpdateDirect(Request $request, $inscriptionId)
    {
        try {
            $user = Auth::user();

            if ($user->role !== 'organisateur') {
                abort(403, 'Accès non autorisé.');
            }

            $inscription = Inscription::with('epreuve.evenement')->findOrFail($inscriptionId);

            // Vérifier que l'inscription appartient à un événement de l'organisateur
            if ($inscription->epreuve->evenement->user_id !== $user->id) {
                abort(403, 'Vous ne pouvez pas modifier cette inscription.');
            }

            $validated = $request->validate([
                'nom' => 'nullable|string|max:255',
                'prenom' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'telephone' => 'nullable|string|max:20',
                'date_naissance' => 'nullable|date|before:today',
                'cin' => 'nullable|string|max:20',
                'genre' => 'nullable|in:Homme,Femme',
                'nationalite' => 'nullable|string|max:100',
                'club' => 'nullable|string|max:255',
                'dossard' => 'nullable|integer|unique:inscriptions,dossard,' . $inscriptionId,
            ]);

            $inscription->update($validated);

            return redirect()->route('organisateur.inscriptions.index')->with('success', 'Inscription modifiée avec succès.');

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController organisateurUpdateDirect', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la modification.');
        }
    }

    /**
     * Supprimer une inscription directement (organisateur)
     */
    public function organisateurDeleteDirect($inscriptionId)
    {
        try {
            $user = Auth::user();

            if ($user->role !== 'organisateur') {
                abort(403, 'Accès non autorisé.');
            }

            $inscription = Inscription::with('epreuve.evenement')->findOrFail($inscriptionId);

            // Vérifier que l'inscription appartient à un événement de l'organisateur
            if ($inscription->epreuve->evenement->user_id !== $user->id) {
                abort(403, 'Vous ne pouvez pas supprimer cette inscription.');
            }

            $inscription->delete();

            return redirect()->route('organisateur.inscriptions.index')->with('success', 'Inscription supprimée avec succès.');

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController organisateurDeleteDirect', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }

    /**
     * API: Récupérer les événements de l'organisateur
     */
    public function getOrganisateurEvents()
    {
        try {
            $user = Auth::user();
            if ($user->role !== 'organisateur') {
                return response()->json(['error' => 'Accès non autorisé'], 403);
            }

            $events = Event::where('user_id', $user->id)
                ->select('id', 'nom')
                ->orderBy('nom')
                ->get();
            return response()->json($events);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du chargement des événements'], 500);
        }
    }

    /**
     * API: Récupérer les épreuves d'un événement de l'organisateur
     */
    public function getOrganisateurEpreuves($eventId)
    {
        try {
            $user = Auth::user();
            if ($user->role !== 'organisateur') {
                return response()->json(['error' => 'Accès non autorisé'], 403);
            }

            // Vérifier que l'événement appartient à l'organisateur
            $event = Event::where('id', $eventId)->where('user_id', $user->id)->first();
            if (!$event) {
                return response()->json(['error' => 'Événement non trouvé'], 404);
            }

            $epreuves = Epreuve::where('evenement_id', $eventId)
                ->select('id', 'nom')
                ->orderBy('nom')
                ->get();
            return response()->json($epreuves);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du chargement des épreuves'], 500);
        }
    }

    /**
     * API: Récupérer une inscription de l'organisateur
     */
    public function getOrganisateurInscription($inscriptionId)
    {
        try {
            $user = Auth::user();
            if ($user->role !== 'organisateur') {
                return response()->json(['error' => 'Accès non autorisé'], 403);
            }

            $inscription = Inscription::with('epreuve.evenement')
                ->whereHas('epreuve.evenement', function($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->findOrFail($inscriptionId);

            return response()->json($inscription);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Inscription non trouvée'], 404);
        }
    }

    public function listInscriptions()
    {
        try {
            // Récupérer le premier événement disponible pour l'affichage
            $event = Event::with('epreuves')->first();

            if (!$event) {
                return redirect()->route('admin.home')->with('error', 'Aucun événement trouvé.');
            }

            $epreuves = $event->epreuves;
            $inscriptions = Inscription::with('epreuve')->get();

            return view('inscriptionx', compact('inscriptions', 'event', 'epreuves'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController listInscriptions', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Ajouter une inscription directement (modal)
     */
    public function adminStoreDirect(Request $request)
    {
        try {
            $user = Auth::user();

            if ($user->role !== 'admin') {
                abort(403, 'Accès non autorisé.');
            }

            // Validation plus permissive pour éviter les erreurs
            $validated = $request->validate([
                'epreuve_id' => 'required|exists:epreuves,id',
                'nom' => 'nullable|string|max:255',
                'prenom' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'telephone' => 'nullable|string|max:20',
                'date_naissance' => 'nullable|date|before:today',
                'cin' => 'nullable|string|max:20',
                'genre' => 'nullable|in:Homme,Femme',
                'nationalite' => 'nullable|string|max:100',
                'club' => 'nullable|string|max:255',
                'dossard' => 'nullable|integer|unique:inscriptions,dossard',
            ]);

            DB::beginTransaction();

            // Générer un dossard si non fourni
            if (empty($validated['dossard'])) {
                do {
                    $dossard = random_int(10000, 99999);
                } while (Inscription::where('dossard', $dossard)->exists());
                $validated['dossard'] = $dossard;
            }

            // Nettoyer les données vides
            $cleanedData = array_filter($validated, function($value) {
                return $value !== null && $value !== '';
            });

            // S'assurer que epreuve_id et dossard sont présents
            $cleanedData['epreuve_id'] = $validated['epreuve_id'];
            $cleanedData['dossard'] = $validated['dossard'];

            Log::info('Creating inscription with data:', $cleanedData);

            $inscription = Inscription::create($cleanedData);

            DB::commit();

            return redirect()->route('admin.inscriptions.index')->with('success', 'Inscription ajoutée avec succès.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation error in adminStoreDirect', [
                'errors' => $e->errors(),
                'input' => $request->all()
            ]);

            $errorMessages = [];
            foreach ($e->errors() as $field => $messages) {
                $errorMessages[] = $field . ': ' . implode(', ', $messages);
            }

            return redirect()->back()->with('error', 'Erreurs de validation: ' . implode(' | ', $errorMessages))->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in InscriptionController adminStoreDirect', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);
            return redirect()->back()->with('error', 'Erreur détaillée: ' . $e->getMessage() . ' (Ligne: ' . $e->getLine() . ')');
        }
    }

    /**
     * Modifier une inscription directement (modal)
     */
    public function adminUpdateDirect(Request $request, $inscriptionId)
    {
        try {
            $user = Auth::user();

            if ($user->role !== 'admin') {
                abort(403, 'Accès non autorisé.');
            }

            $inscription = Inscription::findOrFail($inscriptionId);

            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'telephone' => 'nullable|string|max:20',
                'date_naissance' => 'nullable|date|before:today',
                'cin' => 'nullable|string|max:20',
                'genre' => 'nullable|in:Homme,Femme',
                'nationalite' => 'nullable|string|max:100',
                'club' => 'nullable|string|max:255',
                'dossard' => 'nullable|integer|unique:inscriptions,dossard,' . $inscriptionId,
            ]);

            $inscription->update($validated);

            return redirect()->route('admin.inscriptions.index')->with('success', 'Inscription modifiée avec succès.');

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController adminUpdateDirect', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la modification.');
        }
    }

    /**
     * Supprimer une inscription directement (modal)
     */
    public function adminDeleteDirect($inscriptionId)
    {
        try {
            $user = Auth::user();

            if ($user->role !== 'admin') {
                abort(403, 'Accès non autorisé.');
            }

            $inscription = Inscription::findOrFail($inscriptionId);
            $inscription->delete();

            return redirect()->route('admin.inscriptions.index')->with('success', 'Inscription supprimée avec succès.');

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController adminDeleteDirect', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }

    /**
     * API: Récupérer tous les événements
     */
    public function getEvents()
    {
        try {
            $events = Event::select('id', 'nom')->orderBy('nom')->get();
            return response()->json($events);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du chargement des événements'], 500);
        }
    }

    /**
     * API: Récupérer les épreuves d'un événement
     */
    public function getEpreuves($eventId)
    {
        try {
            $epreuves = Epreuve::where('evenement_id', $eventId)
                ->select('id', 'nom')
                ->orderBy('nom')
                ->get();
            return response()->json($epreuves);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du chargement des épreuves'], 500);
        }
    }

    /**
     * API: Récupérer une inscription par ID
     */
    public function getInscriptionById($inscriptionId)
    {
        try {
            $inscription = Inscription::findOrFail($inscriptionId);
            return response()->json($inscription);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Inscription non trouvée'], 404);
        }
    }

public function getInscription($dossard)
{
    $inscription = Inscription::where('dossard', $dossard)->with('epreuve')->first();

    if (!$inscription) {
        return response()->json(['error' => 'Aucun participant trouvé avec ce dossard.'], 404);
    }

    return response()->json([
        'nom' => $inscription->nom,
        'prenom' => $inscription->prenom,
        'genre' => $inscription->genre,
        'categorie' => $inscription->categorie,
        'club' => $inscription->club,
        'epreuve_id' => $inscription->epreuve_id,
        'epreuve' => $inscription->epreuve,  // Ajout pour renvoyer les détails de l'épreuve
    ]);
}

    /**
     * Affiche le formulaire de création d'inscription avec événement pré-sélectionné
     */
    public function adminCreateForEvent($eventId)
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est admin
            if ($user->role !== 'admin') {
                abort(403, 'Accès non autorisé.');
            }

            $event = Event::with('epreuves')->findOrFail($eventId);

            if ($event->epreuves->isEmpty()) {
                return redirect()->back()->with('error', 'Cet événement n\'a pas d\'épreuves. Veuillez d\'abord créer une épreuve.');
            }

            return view('admin.inscription.create-for-event', compact('event'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController adminCreateForEvent', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Affiche les inscriptions pour un événement spécifique avec modal pré-sélectionné
     */
    public function adminIndexForEvent(Request $request, $eventId)
    {
        try {
            $user = Auth::user();

            // Vérifier que l'utilisateur est admin
            if ($user->role !== 'admin') {
                abort(403, 'Accès non autorisé.');
            }

            $event = Event::with('epreuves')->findOrFail($eventId);

            // Construire la requête avec filtres pour cet événement
            $query = Inscription::with(['epreuve.evenement'])
                ->whereHas('epreuve.evenement', function($q) use ($eventId) {
                    $q->where('id', $eventId);
                });

            // Filtre par épreuve
            if ($request->filled('epreuve_id')) {
                $query->where('epreuve_id', $request->epreuve_id);
            }

            // Filtre par genre
            if ($request->filled('genre')) {
                $query->where('genre', $request->genre);
            }

            // Recherche textuelle
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('nom', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('prenom', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('telephone', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('cin', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('club', 'LIKE', "%{$searchTerm}%");
                });
            }

            // Tri par date de création
            $inscriptions = $query->orderBy('created_at', 'desc')->paginate(20);

            // Récupérer les événements et épreuves pour les filtres
            $events = Event::orderBy('nom')->get();
            $epreuves = $event->epreuves;

            // PASSER $event pour que le modal soit en mode "événement pré-sélectionné"
            $modalMode = 'event'; // Mode événement = pré-sélectionné
            $selectedEvent = $event; // Renommer pour éviter les conflits avec les boucles
            return view('admin.inscription.all', compact('inscriptions', 'events', 'epreuves', 'selectedEvent', 'modalMode'));

        } catch (\Exception $e) {
            Log::error('Error in InscriptionController adminIndexForEvent', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Une erreur est survenue.');
        }
    }

}


