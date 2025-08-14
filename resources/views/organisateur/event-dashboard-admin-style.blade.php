@extends('organisateur.template')

@section('contenu')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Gestion</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('organisateur.template') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $event->nom }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <!-- En-tête de l'événement - IDENTIQUE À L'ADMIN -->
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

        <!-- Statistiques principales - IDENTIQUE À L'ADMIN -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Total Inscriptions</p>
                                <h4 class="my-1 text-info">{{ $totalInscriptions }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $totalInscriptions }}</span> participants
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
                                    <span class="text-success">{{ $epreuves->count() }}</span> configurées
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
                                <p class="mb-0 text-secondary">Sponsors</p>
                                <h4 class="my-1 text-success">{{ $sponsors->count() }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $sponsors->count() }}</span> partenaires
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
                                <p class="mb-0 text-secondary">Arbitres</p>
                                <h4 class="my-1 text-warning">{{ $arbitres->count() }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $arbitres->count() }}</span> assignés
                                </p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                                <i class="bx bx-user-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->

        <!-- Tableau des épreuves - IDENTIQUE À L'ADMIN -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h5 class="mb-0">Épreuves de l'Événement</h5>
                            </div>
                            <div class="font-22 ms-auto">
                                <i class="bx bx-run"></i>
                            </div>
                        </div>
                        <hr/>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Épreuve</th>
                                        <th>Date/Heure</th>
                                        <th>Tarif</th>
                                        <th>Inscriptions</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($epreuves as $epreuve)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ms-2">
                                                        <h6 class="mb-0 font-14">{{ $epreuve->nom }}</h6>
                                                        <p class="mb-0 font-13 text-secondary">{{ $epreuve->description }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($epreuve->date_debut)->format('d/m/Y H:i') }}</td>
                                            <td>{{ number_format($epreuve->tarif, 2) }} TND</td>
                                            <td>
                                                <span class="badge bg-primary">{{ $epreuve->inscriptions_count }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex order-actions">
                                                    <a href="{{ route('organisateur.inscriptions.index') }}?event_id={{ $event->id }}&epreuve_id={{ $epreuve->id }}" 
                                                       class="btn btn-sm btn-outline-primary me-1" title="Voir inscriptions">
                                                        <i class="bx bx-list-ul"></i>
                                                    </a>
                                                    <a href="{{ route('events.epreuves.edit', [$event->id, $epreuve->id]) }}" 
                                                       class="btn btn-sm btn-outline-warning me-1" title="Modifier">
                                                        <i class="bx bx-edit"></i>
                                                    </a>
                                                    <a href="{{ route('admin.dossards.create') }}?event_id={{ $event->id }}&epreuve_id={{ $epreuve->id }}" 
                                                       class="btn btn-sm btn-outline-success" title="Générer dossards">
                                                        <i class="bx bx-id-card"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i class="bx bx-run display-4 text-muted mb-3"></i>
                                                    <p class="text-muted">Aucune épreuve configurée pour cet événement.</p>
                                                    <a href="{{ route('events.epreuves.create', $event->id) }}" class="btn btn-primary">
                                                        <i class="bx bx-plus me-1"></i>Ajouter une épreuve
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions rapides - IDENTIQUE À L'ADMIN -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h5 class="mb-0">Actions Rapides</h5>
                            </div>
                            <div class="font-22 ms-auto">
                                <i class="bx bx-cog"></i>
                            </div>
                        </div>
                        <hr/>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="{{ route('events.epreuves.create', $event->id) }}" class="btn btn-outline-primary w-100">
                                    <i class="bx bx-plus me-1"></i>Ajouter Épreuve
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('organisateur.inscriptions.index') }}?event_id={{ $event->id }}" class="btn btn-outline-info w-100">
                                    <i class="bx bx-list-ul me-1"></i>Voir Inscriptions
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('events.sponsors.index', $event->id) }}" class="btn btn-outline-warning w-100">
                                    <i class="bx bx-building-house me-1"></i>Gérer Sponsors
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('admin.dossards.create') }}?event_id={{ $event->id }}" class="btn btn-outline-success w-100">
                                    <i class="bx bx-id-card me-1"></i>Générer Dossards
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
