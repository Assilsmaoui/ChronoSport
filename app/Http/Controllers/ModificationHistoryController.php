<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModificationHistory;
use App\Models\Event;
use App\Models\Inscription;
use Illuminate\Support\Facades\Auth;

class ModificationHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher l'historique général
     */
    public function index(Request $request)
    {
        $query = ModificationHistory::with('user')->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $modifications = $query->paginate(20);

        // Données pour les filtres
        $modelTypes = ModificationHistory::distinct()->pluck('model_type');
        $actions = ModificationHistory::distinct()->pluck('action');
        $users = \App\Models\User::whereIn('id', ModificationHistory::distinct()->pluck('user_id'))->get();

        return view('admin.modification-history.index', compact('modifications', 'modelTypes', 'actions', 'users'));
    }

    /**
     * Afficher l'historique pour un événement spécifique
     */
    public function eventHistory($eventId)
    {
        $event = Event::findOrFail($eventId);

        // Historique de l'événement lui-même
        $eventHistory = ModificationHistory::where('model_type', Event::class)
                                          ->where('model_id', $eventId)
                                          ->with('user')
                                          ->orderBy('created_at', 'desc')
                                          ->get();

        // Historique des inscriptions de cet événement
        $epreuveIds = $event->epreuves->pluck('id');
        $inscriptionHistory = ModificationHistory::where('model_type', Inscription::class)
                                                ->whereIn('model_id', function($query) use ($epreuveIds) {
                                                    $query->select('id')
                                                          ->from('inscriptions')
                                                          ->whereIn('epreuve_id', $epreuveIds);
                                                })
                                                ->with('user')
                                                ->orderBy('created_at', 'desc')
                                                ->get();

        return view('admin.modification-history.event', compact('event', 'eventHistory', 'inscriptionHistory'));
    }

    /**
     * Afficher les détails d'une modification
     */
    public function show($id)
    {
        $modification = ModificationHistory::with('user')->findOrFail($id);
        return view('admin.modification-history.show', compact('modification'));
    }

    /**
     * Exporter l'historique en CSV
     */
    public function export(Request $request)
    {
        $query = ModificationHistory::with('user')->orderBy('created_at', 'desc');

        // Appliquer les mêmes filtres que l'index
        if ($request->filled('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $modifications = $query->get();

        $filename = 'historique_modifications_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($modifications) {
            $file = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($file, [
                'Date/Heure',
                'Utilisateur',
                'Rôle',
                'Action',
                'Type d\'objet',
                'ID Objet',
                'Description',
                'Adresse IP'
            ]);

            // Données
            foreach ($modifications as $modification) {
                fputcsv($file, [
                    $modification->created_at->format('d/m/Y H:i:s'),
                    $modification->user_name,
                    $modification->user_role,
                    $modification->formatted_action,
                    class_basename($modification->model_type),
                    $modification->model_id,
                    $modification->description,
                    $modification->ip_address
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
