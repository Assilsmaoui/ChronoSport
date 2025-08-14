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
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('organisateur.inscriptions.index') }}">Inscriptions</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $event->nom }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="card">
            <div class="card-body">
                <!-- En-tête avec informations événement/épreuve -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h4 class="mb-2">
                            <i class="bx bx-calendar text-primary me-2"></i>{{ $event->nom }}
                        </h4>
                        <p class="text-muted mb-1">
                            <i class="bx bx-map me-1"></i>{{ $event->ville }} • 
                            <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                        </p>
                        @if($epreuveId)
                            @php $selectedEpreuve = $epreuves->find($epreuveId) @endphp
                            @if($selectedEpreuve)
                                <p class="mb-0">
                                    <span class="badge bg-info">
                                        <i class="bx bx-run me-1"></i>{{ $selectedEpreuve->nom }}
                                    </span>
                                </p>
                            @endif
                        @endif
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('organisateur.inscriptions.index') }}" class="btn btn-outline-secondary me-2">
                            <i class="bx bx-arrow-back"></i> Retour
                        </a>
                        @if($epreuveId)
                            <a href="{{ route('organisateur.inscriptions.create', [$event->id, $epreuveId]) }}" class="btn btn-primary">
                                <i class="bx bx-plus"></i> Nouvelle Inscription
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">Total Inscriptions</h6>
                                        <h4 class="mb-0">{{ $stats['total'] }}</h4>
                                    </div>
                                    <div class="widgets-icons bg-white text-primary">
                                        <i class="bx bx-user-plus"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">Payées</h6>
                                        <h4 class="mb-0">{{ $stats['paid'] }}</h4>
                                    </div>
                                    <div class="widgets-icons bg-white text-success">
                                        <i class="bx bx-check-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">Non Payées</h6>
                                        <h4 class="mb-0">{{ $stats['unpaid'] }}</h4>
                                    </div>
                                    <div class="widgets-icons bg-white text-warning">
                                        <i class="bx bx-time-five"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">Épreuves</h6>
                                        <h4 class="mb-0">{{ $epreuves->count() }}</h4>
                                    </div>
                                    <div class="widgets-icons bg-white text-info">
                                        <i class="bx bx-run"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres et recherche -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <form method="GET" class="d-flex gap-3 align-items-end">
                            <div class="flex-grow-1">
                                <label for="search" class="form-label">Recherche</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="{{ $search }}" placeholder="Nom, prénom, email, dossard...">
                            </div>
                            <div>
                                <label for="payment_status" class="form-label">Statut Paiement</label>
                                <select class="form-select" name="payment_status">
                                    <option value="">Tous</option>
                                    <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Payé</option>
                                    <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>Non payé</option>
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-search"></i> Rechercher
                                </button>
                            </div>
                            <div>
                                <a href="{{ request()->url() }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-reset"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Sélecteur d'épreuve -->
                @if($epreuves->count() > 1)
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('inscriptions.index', [$event->id]) }}" 
                               class="btn {{ !$epreuveId ? 'btn-primary' : 'btn-outline-primary' }}">
                                Toutes les épreuves
                            </a>
                            @foreach($epreuves as $epreuve)
                                <a href="{{ route('inscriptions.index', [$event->id, $epreuve->id]) }}" 
                                   class="btn {{ $epreuveId == $epreuve->id ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ $epreuve->nom }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bx bx-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bx bx-error me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Tableau des inscriptions -->
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'dossard', 'sort_order' => $sortBy === 'dossard' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                                        Dossard
                                        @if($sortBy === 'dossard')
                                            <i class="bx bx-{{ $sortOrder === 'asc' ? 'up' : 'down' }}-arrow-alt"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'nom', 'sort_order' => $sortBy === 'nom' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                                        Participant
                                        @if($sortBy === 'nom')
                                            <i class="bx bx-{{ $sortOrder === 'asc' ? 'up' : 'down' }}-arrow-alt"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Contact</th>
                                <th>Épreuve</th>
                                <th>Statut Paiement</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'created_at', 'sort_order' => $sortBy === 'created_at' && $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                                        Date Inscription
                                        @if($sortBy === 'created_at')
                                            <i class="bx bx-{{ $sortOrder === 'asc' ? 'up' : 'down' }}-arrow-alt"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inscriptions as $inscription)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">#{{ $inscription->dossard }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $inscription->nom }} {{ $inscription->prenom }}</strong>
                                            @if($inscription->date_naissance)
                                                <br><small class="text-muted">{{ \Carbon\Carbon::parse($inscription->date_naissance)->age }} ans</small>
                                            @endif
                                            @if($inscription->genre)
                                                <span class="badge bg-light text-dark">{{ $inscription->genre }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <small>{{ $inscription->email }}</small>
                                            @if($inscription->telephone)
                                                <br><small class="text-muted">{{ $inscription->telephone }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $inscription->epreuve->nom }}</span>
                                    </td>
                                    <td>
                                        @if($inscription->paiements->where('statut', 'completed')->count() > 0)
                                            <span class="badge bg-success">Payé</span>
                                        @else
                                            <span class="badge bg-warning">Non payé</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $inscription->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    title="Voir détails" data-bs-toggle="modal" 
                                                    data-bs-target="#detailsModal{{ $inscription->id }}">
                                                <i class="bx bx-show"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="bx bx-user-x display-4 text-muted mb-3"></i>
                                            <p class="text-muted">Aucune inscription trouvée.</p>
                                            @if($epreuveId)
                                                <a href="{{ route('organisateur.inscriptions.create', [$event->id, $epreuveId]) }}" class="btn btn-primary">
                                                    <i class="bx bx-plus me-1"></i>Ajouter une inscription
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($inscriptions->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $inscriptions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
