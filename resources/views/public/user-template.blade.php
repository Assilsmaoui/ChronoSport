@extends('template')

@section('contenu')
<div class="page-wrapper">
    <div class="page-content">
        
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Événement</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('public.events') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $event->nom }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- En-tête de l'événement -->
        <div class="row">
            <div class="col-12">
                <div class="card border-top border-0 border-4 border-primary">
                    @if($event->image_couverture)
                    <div class="card-header p-0">
                        <img src="{{ asset('storage/' . $event->image_couverture) }}"
                             alt="{{ $event->nom }}"
                             class="img-fluid w-100"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.parentElement.style.display='none';">
                    </div>
                    @endif
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h4 class="mb-0 text-primary">{{ $event->nom }}</h4>
                                <p class="mb-0 text-muted">
                                    <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                                    <i class="bx bx-map ms-3 me-1"></i>{{ $event->ville }}, {{ $event->pays }}
                                </p>
                            </div>
                            <div class="text-end">
                                @if($event->image_profile)
                                <img src="{{ asset('storage/' . $event->image_profile) }}"
                                     alt="{{ $event->nom }}"
                                     class="rounded-circle me-2"
                                     style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #ddd;"
                                     onerror="this.style.display='none';">
                                @endif
                                <span class="badge bg-success fs-6">{{ $event->type }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu de navigation événement -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <a href="{{ route('user.template', $event->id) }}" 
                               class="btn btn-primary">
                                <i class="bx bx-home me-1"></i>Accueil
                            </a>
                            <a href="{{ route('public.event.epreuves', $event->id) }}" 
                               class="btn btn-outline-primary">
                                <i class="bx bx-run me-1"></i>Épreuves
                            </a>
                            <a href="#description" 
                               class="btn btn-outline-primary">
                                <i class="bx bx-info-circle me-1"></i>À propos
                            </a>
                            <a href="#sponsors" 
                               class="btn btn-outline-primary">
                                <i class="bx bx-building-house me-1"></i>Partenaires
                            </a>
                            <a href="{{ route('public.events') }}" 
                               class="btn btn-outline-secondary">
                                <i class="bx bx-arrow-back me-1"></i>Retour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques publiques -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 mb-4">
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Participants</p>
                                <h4 class="my-1 text-info">{{ $totalInscriptions }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $totalInscriptions }}</span> inscrits
                                </p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto">
                                <i class="bx bx-user-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-danger">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Épreuves</p>
                                <h4 class="my-1 text-danger">{{ $epreuves->count() }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $epreuves->count() }}</span> disponibles
                                </p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-bloody text-white ms-auto">
                                <i class="bx bx-run"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Partenaires</p>
                                <h4 class="my-1 text-success">{{ $sponsors->count() }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $sponsors->count() }}</span> sponsors
                                </p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                                <i class="bx bx-building-house"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Date</p>
                                <h4 class="my-1 text-warning">{{ \Carbon\Carbon::parse($event->date)->format('d/m') }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ \Carbon\Carbon::parse($event->date)->format('Y') }}</span>
                                </p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                                <i class="bx bx-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description de l'événement -->
        @if($event->description)
        <div class="row mb-4" id="description">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bx bx-info-circle me-2"></i>À propos de l'événement
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="line-height: 1.8; font-size: 1.1rem;">{{ $event->description }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Épreuves disponibles -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bx bx-run me-2"></i>Épreuves disponibles
                        </h5>
                        <a href="{{ route('public.event.epreuves', $event->id) }}" 
                           class="btn btn-primary btn-sm">
                            <i class="bx bx-list-ul me-1"></i>Voir toutes
                        </a>
                    </div>
                    <div class="card-body">
                        @if($epreuves->count() > 0)
                            <div class="row">
                                @foreach($epreuves->take(6) as $epreuve)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="card border h-100">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $epreuve->nom }}</h6>
                                            <p class="card-text text-muted small">
                                                <i class="bx bx-time me-1"></i>
                                                {{ \Carbon\Carbon::parse($epreuve->date_debut)->format('d/m/Y H:i') }}
                                            </p>
                                            <p class="card-text">
                                                <strong class="text-success">{{ number_format($epreuve->tarif, 2) }} TND</strong>
                                            </p>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('inscription.create', [$event->id, $epreuve->id]) }}" 
                                                   class="btn btn-primary btn-sm flex-fill">
                                                    <i class="bx bx-user-plus me-1"></i>S'inscrire
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bx bx-run display-4 text-muted mb-3"></i>
                                <p class="text-muted">Aucune épreuve disponible pour le moment.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sponsors -->
        @if($sponsors->count() > 0)
        <div class="row mb-4" id="sponsors">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="bx bx-building-house me-2"></i>Nos partenaires
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($sponsors as $sponsor)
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
                                    <i class="bx bx-link-external me-1"></i>Visiter le site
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

        <!-- Actions principales -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow">
                    <div class="card-body text-center p-4">
                        <h4 class="mb-3">Prêt à participer ?</h4>
                        <p class="text-muted mb-4">Rejoignez-nous pour cette aventure sportive !</p>
                        <div class="d-flex gap-3 justify-content-center flex-wrap">
                            <a href="{{ route('public.event.epreuves', $event->id) }}" 
                               class="btn btn-primary btn-lg px-4">
                                <i class="bx bx-run me-2"></i>Voir les épreuves
                            </a>
                            <a href="{{ route('public.events') }}" 
                               class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bx bx-arrow-back me-2"></i>Autres événements
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.btn {
    transition: all 0.2s ease;
}

.widgets-icons-2 {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
</style>
@endsection
