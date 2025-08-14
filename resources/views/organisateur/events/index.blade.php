@extends('organisateur.simple-template')

@section('content')
<div class="page-wrapper">
    <div class="page-content">

        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Gestion</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Mes Événements</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('organisateur.events.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
                    <i class="bx bxs-plus-square"></i> Nouvel Événement
                </a>
            </div>
        </div>
        <!-- End Breadcrumb -->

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

        <!-- Filtres et Recherche -->
        <div class="card">
            <div class="card-body">
                <div class="d-lg-flex align-items-center mb-4 gap-3">
                    <h5 class="mb-0">
                        <i class="bx bx-calendar me-2"></i>Mes Événements
                    </h5>
                </div>

                <!-- Filtres -->
                <form action="{{ route('organisateur.events.index') }}" method="GET" id="filterForm">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Recherche</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bx bx-search"></i></span>
                                <input type="text" name="search" class="form-control" 
                                       placeholder="Nom, ville, type..." 
                                       value="{{ $search }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="upcoming" {{ $status === 'upcoming' ? 'selected' : '' }}>À venir</option>
                                <option value="ongoing" {{ $status === 'ongoing' ? 'selected' : '' }}>En cours</option>
                                <option value="past" {{ $status === 'past' ? 'selected' : '' }}>Terminés</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="">Tous les types</option>
                                @foreach($types as $typeOption)
                                    <option value="{{ $typeOption }}" {{ $type === $typeOption ? 'selected' : '' }}>
                                        {{ $typeOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tri</label>
                            <select name="sort_by" class="form-select">
                                <option value="date" {{ $sortBy === 'date' ? 'selected' : '' }}>Date</option>
                                <option value="nom" {{ $sortBy === 'nom' ? 'selected' : '' }}>Nom</option>
                                <option value="ville" {{ $sortBy === 'ville' ? 'selected' : '' }}>Ville</option>
                                <option value="created_at" {{ $sortBy === 'created_at' ? 'selected' : '' }}>Création</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Actions</label>
                            <div class="d-flex gap-2 mt-1">
                                <button type="submit" name="sort_order" value="asc" 
                                        class="btn btn-outline-secondary {{ $sortOrder === 'asc' ? 'active' : '' }}">
                                    <i class="bx bx-sort-up"></i>
                                </button>
                                <button type="submit" name="sort_order" value="desc" 
                                        class="btn btn-outline-secondary {{ $sortOrder === 'desc' ? 'active' : '' }}">
                                    <i class="bx bx-sort-down"></i>
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-filter"></i>
                                </button>
                                <a href="{{ route('organisateur.events.index') }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-reset"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des Événements -->
        <div class="card">
            <div class="card-body">
                @if($evenements->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Événement</th>
                                    <th>Localisation</th>
                                    <th>Date & Statut</th>
                                    <th>Statistiques</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($evenements as $event)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    @if($event->image_couverture)
                                                        <img src="{{ asset('storage/' . $event->image_couverture) }}" 
                                                             alt="{{ $event->nom }}" 
                                                             class="rounded" 
                                                             style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                             style="width: 50px; height: 50px;">
                                                            <i class="bx bx-calendar text-muted"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">{{ $event->nom }}</h6>
                                                    <p class="mb-0 text-muted small">{{ $event->type }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <p class="mb-1"><i class="bx bx-map me-1"></i>{{ $event->ville }}</p>
                                                <p class="mb-0 text-muted small">{{ $event->pays }}</p>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <p class="mb-1">
                                                    <i class="bx bx-calendar me-1"></i>
                                                    {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                                                </p>
                                                @php
                                                    $now = now();
                                                    $eventDate = \Carbon\Carbon::parse($event->date);
                                                @endphp
                                                @if($eventDate->isFuture())
                                                    <span class="badge bg-success">À venir</span>
                                                @elseif($eventDate->isToday())
                                                    <span class="badge bg-warning">Aujourd'hui</span>
                                                @else
                                                    <span class="badge bg-secondary">Terminé</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <small class="text-muted">
                                                    <i class="bx bx-trophy me-1"></i>{{ $event->epreuves_count ?? 0 }} épreuve(s)
                                                </small>
                                                <small class="text-muted">
                                                    <i class="bx bx-group me-1"></i>{{ $event->sponsors_count ?? 0 }} sponsor(s)
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('organisateur.template.event', $event->id) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Afficher">
                                                    <i class="bx bx-show"></i>
                                                </a>
                                                <a href="{{ route('admin.event.edit', $event->id) }}" 
                                                   class="btn btn-sm btn-outline-warning" 
                                                   title="Modifier">
                                                    <i class="bx bx-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        title="Supprimer"
                                                        onclick="confirmDelete('{{ $event->id }}', '{{ $event->nom }}')">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            <p class="text-muted mb-0">
                                Affichage de {{ $evenements->firstItem() }} à {{ $evenements->lastItem() }} 
                                sur {{ $evenements->total() }} événements
                            </p>
                        </div>
                        <div>
                            {{ $evenements->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-calendar-x display-4 text-muted"></i>
                        </div>
                        <h5 class="text-muted">Aucun événement trouvé</h5>
                        <p class="text-muted">
                            @if($search || $status || $type)
                                Aucun événement ne correspond à vos critères de recherche.
                                <br>
                                <a href="{{ route('organisateur.events.index') }}" class="btn btn-outline-primary mt-2">
                                    <i class="bx bx-reset me-1"></i>Réinitialiser les filtres
                                </a>
                            @else
                                Vous n'avez pas encore créé d'événement.
                                <br>
                                <a href="{{ route('organisateur.events.create') }}" class="btn btn-primary mt-2">
                                    <i class="bx bx-plus me-1"></i>Créer votre premier événement
                                </a>
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- Modal de confirmation de suppression -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="text-warning me-3">
                        <i class="bx bx-error-circle display-6"></i>
                    </div>
                    <div>
                        <h6 class="mb-1">Attention !</h6>
                        <p class="mb-0">Cette action est irréversible.</p>
                    </div>
                </div>
                <p>Êtes-vous sûr de vouloir supprimer l'événement <strong id="eventName"></strong> ?</p>
                <div class="alert alert-warning">
                    <small>
                        <i class="bx bx-info-circle me-1"></i>
                        Toutes les épreuves, sponsors et données associées seront également supprimés.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bx bx-trash me-1"></i>Supprimer définitivement
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Fonction de confirmation de suppression
    function confirmDelete(eventId, eventName) {
        document.getElementById('eventName').textContent = eventName;
        document.getElementById('deleteForm').action = `/admin/event/destroy/${eventId}`;
        
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }

    // Auto-submit des filtres avec debounce
    let searchTimeout;
    document.querySelector('input[name="search"]').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 500);
    });

    // Auto-submit pour les selects
    document.querySelectorAll('select[name="status"], select[name="type"], select[name="sort_by"]').forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
</script>
@endpush
