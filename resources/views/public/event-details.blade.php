@extends('template')

@section('contenu')
<div class="page-wrapper">
    <div class="page-content">
        
        <!-- Image de couverture -->
        @if($event->image_couverture)
        <div class="event-cover-image mb-4">
            <img src="{{ asset('storage/' . $event->image_couverture) }}" 
                 alt="{{ $event->nom }}" 
                 class="img-fluid w-100" 
                 style="height: 400px; object-fit: cover; border-radius: 10px;">
        </div>
        @endif

        <!-- En-tête de l'événement -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h1 class="mb-2 text-primary">{{ $event->nom }}</h1>
                                <div class="event-meta">
                                    <p class="mb-1 text-muted">
                                        <i class="bx bx-calendar me-2"></i>
                                        <strong>Date :</strong> {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                                    </p>
                                    <p class="mb-1 text-muted">
                                        <i class="bx bx-map me-2"></i>
                                        <strong>Lieu :</strong> {{ $event->ville }}, {{ $event->pays }}
                                    </p>
                                    <p class="mb-1 text-muted">
                                        <i class="bx bx-category me-2"></i>
                                        <strong>Type :</strong> {{ $event->type }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-end">
                                @if($event->image_profile)
                                <img src="{{ asset('storage/' . $event->image_profile) }}" 
                                     alt="{{ $event->nom }}" 
                                     class="rounded-circle mb-3" 
                                     style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #007bff;">
                                @endif
                                <div>
                                    <a href="{{ route('public.event.epreuves', $event->id) }}" 
                                       class="btn btn-primary btn-lg px-4">
                                        <i class="bx bx-user-plus me-2"></i>S'inscrire
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description de l'événement -->
        @if($event->description)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-header bg-light">
                        <h4 class="mb-0">
                            <i class="bx bx-info-circle me-2"></i>À propos de l'événement
                        </h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="line-height: 1.8;">{{ $event->description }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Informations détaillées -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow h-100">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bx bx-detail me-2"></i>Informations détaillées
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="info-item mb-3">
                            <strong>Date de début :</strong>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</span>
                        </div>
                        @if($event->date_fin)
                        <div class="info-item mb-3">
                            <strong>Date de fin :</strong>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($event->date_fin)->format('d/m/Y') }}</span>
                        </div>
                        @endif
                        <div class="info-item mb-3">
                            <strong>Lieu :</strong>
                            <span class="text-muted">{{ $event->ville }}, {{ $event->pays }}</span>
                        </div>
                        <div class="info-item mb-3">
                            <strong>Type d'événement :</strong>
                            <span class="badge bg-primary">{{ $event->type }}</span>
                        </div>
                        @if($event->site_web)
                        <div class="info-item mb-3">
                            <strong>Site web :</strong>
                            <a href="{{ $event->site_web }}" target="_blank" class="text-primary">
                                {{ $event->site_web }}
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border-0 shadow h-100">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bx bx-run me-2"></i>Épreuves disponibles
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($event->epreuves->count() > 0)
                            @foreach($event->epreuves as $epreuve)
                            <div class="epreuve-item mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $epreuve->nom }}</h6>
                                        <p class="mb-1 text-muted small">
                                            <i class="bx bx-time me-1"></i>
                                            {{ \Carbon\Carbon::parse($epreuve->date_debut)->format('d/m/Y H:i') }}
                                        </p>
                                        @if($epreuve->description)
                                        <p class="mb-1 text-muted small">{{ $epreuve->description }}</p>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        <div class="price mb-2">
                                            <strong class="text-success">{{ number_format($epreuve->tarif, 2) }} TND</strong>
                                        </div>
                                        <a href="{{ route('inscription.create', [$event->id, $epreuve->id]) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            S'inscrire
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted">Aucune épreuve disponible pour le moment.</p>
                        @endif
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('public.event.epreuves', $event->id) }}" 
                               class="btn btn-primary">
                                <i class="bx bx-list-ul me-2"></i>Voir toutes les épreuves
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sponsors -->
        @if($event->sponsors->count() > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bx bx-building-house me-2"></i>Nos partenaires
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($event->sponsors as $sponsor)
                            <div class="col-md-3 col-sm-6 mb-3 text-center">
                                @if($sponsor->logo)
                                <img src="{{ asset('storage/' . $sponsor->logo) }}" 
                                     alt="{{ $sponsor->nom }}" 
                                     class="img-fluid mb-2" 
                                     style="max-height: 80px; object-fit: contain;">
                                @endif
                                <h6 class="mb-1">{{ $sponsor->nom }}</h6>
                                @if($sponsor->site_web)
                                <a href="{{ $sponsor->site_web }}" target="_blank" class="text-primary small">
                                    Visiter le site
                                </a>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-body text-center p-4">
                        <h4 class="mb-3">Prêt à participer ?</h4>
                        <p class="text-muted mb-4">Choisissez votre épreuve et inscrivez-vous dès maintenant !</p>
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="{{ route('public.event.epreuves', $event->id) }}" 
                               class="btn btn-primary btn-lg px-4">
                                <i class="bx bx-list-ul me-2"></i>Voir les épreuves
                            </a>
                            <a href="{{ route('public.events') }}" 
                               class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bx bx-arrow-back me-2"></i>Retour aux événements
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
.event-cover-image {
    position: relative;
    overflow: hidden;
}

.event-meta p {
    font-size: 1.1rem;
}

.info-item {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 10px;
}

.info-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.epreuve-item {
    transition: all 0.3s ease;
}

.epreuve-item:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}
</style>
@endsection
