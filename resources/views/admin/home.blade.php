@extends('admin.template')

@section('content')
<?php
// Définition de toutes les variables pour éviter les erreurs 'Undefined variable'
try {
    // Variables de base
    $totalEvents = $totalEvents ?? \App\Models\Event::count();
    $totalInscriptions = $totalInscriptions ?? \App\Models\Inscription::count();
    $totalSponsors = $totalSponsors ?? \App\Models\Sponsor::count();
    $totalUsers = $totalUsers ?? \App\Models\User::count();

    // Variables de croissance
    $recentEvents = $recentEvents ?? \App\Models\Event::where('created_at', '>=', now()->subDays(30))->count();
    $recentInscriptions = $recentInscriptions ?? \App\Models\Inscription::where('created_at', '>=', now()->subDays(30))->count();
    $recentUsers = $recentUsers ?? \App\Models\User::where('created_at', '>=', now()->subDays(30))->count();

    // Top événements
    $topEvents = $topEvents ?? \App\Models\Event::with(['epreuves.inscriptions'])
                  ->get()
                  ->map(function($event) {
                      $event->inscriptions_count = $event->epreuves->sum(function($epreuve) {
                          return $epreuve->inscriptions->count();
                      });
                      return $event;
                  })
                  ->sortByDesc('inscriptions_count')
                  ->take(5);

    // Utilisateurs par rôle
    $usersByRole = $usersByRole ?? \App\Models\User::selectRaw('role, COUNT(*) as count')
                   ->groupBy('role')
                   ->get()
                   ->pluck('count', 'role')
                   ->toArray();

    // Types d'événements
    $eventsByType = $eventsByType ?? \App\Models\Event::selectRaw('type, COUNT(*) as count')
                    ->groupBy('type')
                    ->get()
                    ->pluck('count', 'type')
                    ->toArray();

    // Données mensuelles
    if (!isset($eventsByMonth) || empty($eventsByMonth)) {
        $eventsByMonth = [];
        $inscriptionsByMonth = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->format('Y-m');
            $eventsByMonth[$month] = \App\Models\Event::whereYear('created_at', $date->year)
                                     ->whereMonth('created_at', $date->month)
                                     ->count();
            $inscriptionsByMonth[$month] = \App\Models\Inscription::whereYear('created_at', $date->year)
                                           ->whereMonth('created_at', $date->month)
                                           ->count();
        }
    }

    $year = $year ?? date('Y');

} catch (Exception $e) {
    // Valeurs par défaut en cas d'erreur
    $totalEvents = 0;
    $totalInscriptions = 0;
    $totalSponsors = 0;
    $totalUsers = 0;
    $recentEvents = 0;
    $recentInscriptions = 0;
    $recentUsers = 0;
    $topEvents = collect([]);
    $usersByRole = [];
    $eventsByType = [];
    $eventsByMonth = [];
    $inscriptionsByMonth = [];
    $year = date('Y');
}
?>
<div class="page-wrapper">
    <div class="page-content">
        <!-- Header avec salutation -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 bg-gradient-primary text-white">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="mb-1">Bonjour, {{ Auth::user()->prenom }} !</h3>
                                <p class="mb-0 opacity-75">Voici un aperçu de votre plateforme ChronoSports</p>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 opacity-75">{{ now()->format('d/m/Y') }}</h6>
                                <small class="opacity-75">{{ now()->format('H:i') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="mb-0 text-muted">Total Événements</h6>
                                <h3 class="mb-0 text-primary">{{ \App\Models\Event::count() }}</h3>
                                <small class="text-success">
                                    <i class="bx bx-up-arrow-alt"></i>+{{ \App\Models\Event::where('created_at', '>=', now()->subDays(30))->count() }} ce mois
                                </small>
                            </div>
                            <div class="widget-icon bg-primary text-white">
                                <i class="bx bx-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="mb-0 text-muted">Total Inscriptions</h6>
                                <h3 class="mb-0 text-success">{{ \App\Models\Inscription::count() }}</h3>
                                <small class="text-success">
                                    <i class="bx bx-up-arrow-alt"></i>+{{ \App\Models\Inscription::where('created_at', '>=', now()->subDays(30))->count() }} ce mois
                                </small>
                            </div>
                            <div class="widget-icon bg-success text-white">
                                <i class="bx bx-user-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="mb-0 text-muted">Total Sponsors</h6>
                                <h3 class="mb-0 text-warning">{{ \App\Models\Sponsor::count() }}</h3>
                                <small class="text-muted">Partenaires actifs</small>
                            </div>
                            <div class="widget-icon bg-warning text-white">
                                <i class="bx bx-building-house"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="mb-0 text-muted">Total Utilisateurs</h6>
                                <h3 class="mb-0 text-info">{{ \App\Models\User::count() }}</h3>
                                <small class="text-success">
                                    <i class="bx bx-up-arrow-alt"></i>+{{ \App\Models\User::where('created_at', '>=', now()->subDays(30))->count() }} ce mois
                                </small>
                            </div>
                            <div class="widget-icon bg-info text-white">
                                <i class="bx bx-group"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques et données -->
        <div class="row g-3 mb-4">
            <!-- Graphique des événements -->
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0"><i class="bx bx-line-chart me-2"></i>Évolution des Événements et Inscriptions</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="eventsChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Répartition par type -->
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0"><i class="bx bx-pie-chart me-2"></i>Types d'Événements</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="typesChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Événements à venir et activité récente -->
        <div class="row g-3 mb-4">
            <!-- Événements à venir -->
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                        <h6 class="mb-0"><i class="bx bx-calendar-event me-2"></i>Événements à Venir</h6>
                        <a href="{{ route('admin.event.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>
                    <div class="card-body">
                        @php
                            $upcomingEvents = \App\Models\Event::where('date', '>=', now())->orderBy('date')->limit(5)->get();
                        @endphp

                        @if($upcomingEvents->count() > 0)
                            @foreach($upcomingEvents as $event)
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="event-date text-center me-3">
                                    <div class="bg-primary text-white rounded p-2" style="min-width: 60px;">
                                        <div class="fw-bold">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</div>
                                        <small>{{ \Carbon\Carbon::parse($event->date)->format('M') }}</small>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $event->nom }}</h6>
                                    <p class="mb-0 text-muted">
                                        <i class="bx bx-map me-1"></i>{{ $event->ville }}
                                        <span class="ms-2">
                                            <i class="bx bx-time me-1"></i>{{ \Carbon\Carbon::parse($event->date)->diffForHumans() }}
                                        </span>
                                    </p>
                                </div>
                                <div>
                                    <a href="#" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-show"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bx bx-calendar-x fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Aucun événement à venir</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Activité récente -->
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                        <h6 class="mb-0"><i class="bx bx-history me-2"></i>Activité Récente</h6>
                        <a href="{{ route('admin.modification-history.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
                    </div>
                    <div class="card-body">
                        @php
                            $recentActivity = \App\Models\ModificationHistory::orderBy('created_at', 'desc')->limit(8)->get();
                        @endphp

                        @if($recentActivity->count() > 0)
                            @foreach($recentActivity as $activity)
                            <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                                <div class="activity-icon me-3">
                                    @if($activity->action == 'create')
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <i class="bx bx-plus fs-6"></i>
                                        </div>
                                    @elseif($activity->action == 'update')
                                        <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <i class="bx bx-edit fs-6"></i>
                                        </div>
                                    @else
                                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <i class="bx bx-trash fs-6"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fs-6">{{ $activity->user_name }}</h6>
                                    <p class="mb-1 text-muted small">{{ Str::limit($activity->description, 60) }}</p>
                                    <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bx bx-history fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Aucune activité récente</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Top événements et utilisateurs par rôle -->
        <div class="row g-3">
            <!-- Top événements -->
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0"><i class="bx bx-trophy me-2"></i>Top 5 Événements (par inscriptions)</h6>
                    </div>
                    <div class="card-body">
                        @if($topEvents->count() > 0)
                            @foreach($topEvents as $index => $event)
                            <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="rank-badge me-3">
                                    <div class="bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'light') }} text-{{ $index <= 1 ? 'white' : 'dark' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <strong>{{ $index + 1 }}</strong>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $event->nom }}</h6>
                                    <p class="mb-0 text-muted">
                                        <i class="bx bx-map me-1"></i>{{ $event->ville }}
                                        <span class="ms-2">
                                            <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                                        </span>
                                    </p>
                                </div>
                                <div class="text-end">
                                    <h5 class="mb-0 text-primary">{{ $event->inscriptions_count }}</h5>
                                    <small class="text-muted">inscriptions</small>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bx bx-trophy fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Aucun événement avec inscriptions</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Utilisateurs par rôle -->
            <div class="col-xl-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent">
                        <h6 class="mb-0"><i class="bx bx-group me-2"></i>Utilisateurs par Rôle</h6>
                    </div>
                    <div class="card-body">
                        @foreach($usersByRole as $role => $count)
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center">
                                <div class="role-icon me-3">
                                    @if($role == 'admin')
                                        <i class="bx bx-shield text-danger fs-5"></i>
                                    @elseif($role == 'organisateur')
                                        <i class="bx bx-user-check text-primary fs-5"></i>
                                    @elseif($role == 'arbitre')
                                        <i class="bx bx-user text-warning fs-5"></i>
                                    @else
                                        <i class="bx bx-user text-muted fs-5"></i>
                                    @endif
                                </div>
                                <span class="fw-medium">{{ ucfirst($role) }}</span>
                            </div>
                            <span class="badge bg-light text-dark">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Styles personnalisés -->
<style>
.widget-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.event-date {
    min-width: 60px;
}

.activity-icon {
    flex-shrink: 0;
}

.rank-badge {
    flex-shrink: 0;
}
</style>

<!-- Scripts pour les graphiques -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des événements et inscriptions
    const eventsCtx = document.getElementById('eventsChart').getContext('2d');
    new Chart(eventsCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($eventsByMonth)) !!},
            datasets: [{
                label: 'Événements',
                data: {!! json_encode(array_values($eventsByMonth)) !!},
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Inscriptions',
                data: {!! json_encode(array_values($inscriptionsByMonth)) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Graphique des types d'événements
    const typesCtx = document.getElementById('typesChart').getContext('2d');
    new Chart(typesCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($eventsByType)) !!},
            datasets: [{
                data: {!! json_encode(array_values($eventsByType)) !!},
                backgroundColor: [
                    '#667eea',
                    '#28a745',
                    '#ffc107',
                    '#dc3545',
                    '#17a2b8',
                    '#6f42c1'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
});
</script>
@endsection
