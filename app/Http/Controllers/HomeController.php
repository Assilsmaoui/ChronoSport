<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Paiement;
use App\Models\Event;
use App\Models\Inscription;
use App\Models\Epreuve;
use App\Models\Sponsor;
use App\Models\ModificationHistory;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
public function index(Request $request)
{
    $user = Auth::user();

    // Initialiser les variables par défaut pour éviter les erreurs
    $totalEvents = 0;
    $totalInscriptions = 0;
    $totalSponsors = 0;
    $totalUsers = 0;
    $recentEvents = 0;
    $recentInscriptions = 0;
    $recentUsers = 0;
    $upcomingEvents = collect([]);
    $eventsByMonth = [];
    $inscriptionsByMonth = [];
    $topEvents = collect([]);
    $eventsByType = [];
    $recentActivity = collect([]);
    $usersByRole = [];
    $revenueByMonth = [];
    $year = now()->year;

    // Nettoyer le rôle pour éviter les problèmes d'espaces
    $userRole = trim(strtolower($user->role));

    if ($userRole === 'organisateur') {
        $year = now()->year;

        // Get monthly payment stats (comme dans AdminController@template1)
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
    elseif ($user->role === 'arbitre') {
        return view('arbitre.home');
    }
    elseif ($userRole === 'admin') {
        try {
            // Statistiques générales
            $totalEvents = Event::count();
            $totalInscriptions = Inscription::count();
            $totalSponsors = Sponsor::count();
            $totalUsers = \App\Models\User::count();

            // Croissance récente (30 derniers jours)
            $recentEvents = Event::where('created_at', '>=', now()->subDays(30))->count();
            $recentInscriptions = Inscription::where('created_at', '>=', now()->subDays(30))->count();
            $recentUsers = \App\Models\User::where('created_at', '>=', now()->subDays(30))->count();
        } catch (Exception $e) {
            // Valeurs par défaut en cas d'erreur
            $totalEvents = 0;
            $totalInscriptions = 0;
            $totalSponsors = 0;
            $totalUsers = 0;
            $recentEvents = 0;
            $recentInscriptions = 0;
            $recentUsers = 0;
        }

        try {
            // Événements à venir
            $upcomingEvents = Event::where('date', '>=', now())
                                  ->orderBy('date')
                                  ->limit(5)
                                  ->get();
        } catch (Exception $e) {
            $upcomingEvents = collect([]);
        }

        try {
            // Événements par mois (12 derniers mois)
            $eventsByMonth = [];
            $inscriptionsByMonth = [];

            for ($i = 11; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $month = $date->format('Y-m');

                $eventsByMonth[$month] = Event::whereYear('created_at', $date->year)
                                             ->whereMonth('created_at', $date->month)
                                             ->count();

                $inscriptionsByMonth[$month] = Inscription::whereYear('created_at', $date->year)
                                                         ->whereMonth('created_at', $date->month)
                                                         ->count();
            }
        } catch (Exception $e) {
            $eventsByMonth = [];
            $inscriptionsByMonth = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $month = $date->format('Y-m');
                $eventsByMonth[$month] = 0;
                $inscriptionsByMonth[$month] = 0;
            }
        }

        try {
            // Top 5 événements par nombre d'inscriptions
            $topEvents = Event::with(['epreuves.inscriptions'])
                          ->get()
                          ->map(function($event) {
                              $event->inscriptions_count = $event->epreuves->sum(function($epreuve) {
                                  return $epreuve->inscriptions->count();
                              });
                              return $event;
                          })
                          ->sortByDesc('inscriptions_count')
                          ->take(5);
        } catch (Exception $e) {
            $topEvents = collect([]);
        }

        try {
            // Répartition par type d'événement
            $eventsByType = Event::selectRaw('type, COUNT(*) as count')
                                ->groupBy('type')
                                ->get()
                                ->pluck('count', 'type')
                                ->toArray();
        } catch (Exception $e) {
            $eventsByType = [];
        }

        try {
            // Activité récente (dernières modifications)
            $recentActivity = ModificationHistory::with('user')
                                                ->orderBy('created_at', 'desc')
                                                ->limit(8)
                                                ->get();
        } catch (Exception $e) {
            $recentActivity = collect([]);
        }

        try {
            // Statistiques des utilisateurs par rôle
            $usersByRole = \App\Models\User::selectRaw('role, COUNT(*) as count')
                                         ->groupBy('role')
                                         ->get()
                                         ->pluck('count', 'role')
                                         ->toArray();
        } catch (Exception $e) {
            $usersByRole = [];
        }

        // Revenus mensuels
        $year = $request->query('year', now()->year);
        $monthlyRevenue = Paiement::selectRaw('MONTH(date) as month, SUM(montant) as total')
                                ->whereYear('date', $year)
                                ->groupBy('month')
                                ->orderBy('month')
                                ->get()
                                ->pluck('total', 'month')
                                ->toArray();

        // Remplir les mois manquants avec 0
        $revenueByMonth = [];
        for ($i = 1; $i <= 12; $i++) {
            $revenueByMonth[$i] = $monthlyRevenue[$i] ?? 0;
        }

        return view('admin.home', compact(
            'totalEvents',
            'totalInscriptions',
            'totalSponsors',
            'totalUsers',
            'recentEvents',
            'recentInscriptions',
            'recentUsers',
            'upcomingEvents',
            'eventsByMonth',
            'inscriptionsByMonth',
            'topEvents',
            'eventsByType',
            'recentActivity',
            'usersByRole',
            'revenueByMonth',
            'year'
        ));
    }
    else {
        // Si aucun rôle ne correspond, rediriger vers admin.home avec des valeurs par défaut
        return view('admin.home', compact(
            'totalEvents',
            'totalInscriptions',
            'totalSponsors',
            'totalUsers',
            'recentEvents',
            'recentInscriptions',
            'recentUsers',
            'upcomingEvents',
            'eventsByMonth',
            'inscriptionsByMonth',
            'topEvents',
            'eventsByType',
            'recentActivity',
            'usersByRole',
            'revenueByMonth',
            'year'
        ));
    }
}


    // In your controller

}
