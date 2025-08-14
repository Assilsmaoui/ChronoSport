@extends('admin.template')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1>Dashboard Admin - ChronoSports</h1>
            <p>Bonjour {{ Auth::user()->prenom }} {{ Auth::user()->nom }} !</p>
        </div>
    </div>
    
    <!-- Statistiques simples -->
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Événements</h5>
                    <h2 class="text-primary">{{ \App\Models\Event::count() }}</h2>
                    <small class="text-muted">Total</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Inscriptions</h5>
                    <h2 class="text-success">{{ \App\Models\Inscription::count() }}</h2>
                    <small class="text-muted">Total</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Sponsors</h5>
                    <h2 class="text-warning">{{ \App\Models\Sponsor::count() }}</h2>
                    <small class="text-muted">Total</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Utilisateurs</h5>
                    <h2 class="text-info">{{ \App\Models\User::count() }}</h2>
                    <small class="text-muted">Total</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Événements récents -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Événements à Venir</h5>
                </div>
                <div class="card-body">
                    @php
                        $upcomingEvents = \App\Models\Event::where('date', '>=', now())->orderBy('date')->limit(5)->get();
                    @endphp
                    
                    @if($upcomingEvents->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($upcomingEvents as $event)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $event->nom }}</strong><br>
                                    <small class="text-muted">{{ $event->ville }} - {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $event->type }}</span>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">Aucun événement à venir</p>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Statistiques Récentes</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>Événements ce mois :</strong> 
                            {{ \App\Models\Event::where('created_at', '>=', now()->subDays(30))->count() }}
                        </li>
                        <li class="mb-2">
                            <strong>Inscriptions ce mois :</strong> 
                            {{ \App\Models\Inscription::where('created_at', '>=', now()->subDays(30))->count() }}
                        </li>
                        <li class="mb-2">
                            <strong>Nouveaux utilisateurs :</strong> 
                            {{ \App\Models\User::where('created_at', '>=', now()->subDays(30))->count() }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Types d'événements -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Types d'Événements</h5>
                </div>
                <div class="card-body">
                    @php
                        $eventTypes = \App\Models\Event::selectRaw('type, COUNT(*) as count')
                                      ->groupBy('type')
                                      ->get();
                    @endphp
                    
                    @if($eventTypes->count() > 0)
                        <div class="row">
                            @foreach($eventTypes as $typeData)
                            <div class="col-md-3">
                                <div class="text-center">
                                    <h4>{{ $typeData->count }}</h4>
                                    <p class="text-muted">{{ $typeData->type }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Aucune donnée de type disponible</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Actions rapides -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <div class="btn-group" role="group">
                        <a href="#" class="btn btn-primary">Nouvel Événement</a>
                        <a href="#" class="btn btn-success">Voir Inscriptions</a>
                        <a href="#" class="btn btn-warning">Gérer Sponsors</a>
                        <a href="#" class="btn btn-info">Utilisateurs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card-body {
    padding: 20px;
}

h2 {
    font-size: 2.5rem;
    font-weight: bold;
}

.text-primary { color: #007bff !important; }
.text-success { color: #28a745 !important; }
.text-warning { color: #ffc107 !important; }
.text-info { color: #17a2b8 !important; }
</style>
@endsection
