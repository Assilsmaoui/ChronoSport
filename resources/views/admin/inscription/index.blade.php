@extends('admin.template')

@section('contenu')
<div class="page-wrapper">
    <div class="page-content">

        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Gestion</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.event.index') }}">Événements</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Inscriptions</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('admin.inscriptions.create', ['event' => $event->id, 'epreuve' => $epreuveId ?? $epreuves->first()->id ?? '']) }}"
                   class="btn btn-primary radius-30 mt-2 mt-lg-0">
                    <i class="bx bxs-plus-square"></i> Nouvelle Inscription
                </a>
            </div>
        </div>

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

        <!-- En-tête de l'événement -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    @if($event->image_couverture)
                        <img src="{{ asset('storage/' . $event->image_couverture) }}"
                             alt="{{ $event->nom }}"
                             class="rounded me-3"
                             style="width: 60px; height: 60px; object-fit: cover;">
                    @endif
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ $event->nom }}</h4>
                        <p class="mb-0 text-muted">
                            <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                            <i class="bx bx-map ms-3 me-1"></i>{{ $event->ville }}, {{ $event->pays }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-12 col-lg-4">
                <div class="card radius-10 border-start border-0 border-3 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Total Inscriptions</p>
                                <h4 class="my-1 text-info">{{ $stats['total'] }}</h4>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto">
                                <i class="bx bx-group"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card radius-10 border-start border-0 border-3 border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Paiements Confirmés</p>
                                <h4 class="my-1 text-success">{{ $stats['paid'] }}</h4>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                                <i class="bx bx-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card radius-10 border-start border-0 border-3 border-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">En Attente</p>
                                <h4 class="my-1 text-warning">{{ $stats['unpaid'] }}</h4>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                                <i class="bx bx-time-five"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Filtres et Recherche -->
        <div class="card">
            <div class="card-body">
                <div class="d-lg-flex align-items-center mb-4 gap-3">
                    <h5 class="mb-0">
                        <i class="bx bx-group me-2"></i>Gestion des Inscriptions
                    </h5>
                </div>

                <!-- Filtres -->
                <form action="{{ route('inscriptions.index', ['event' => $event->id, 'epreuve' => $epreuveId]) }}" method="GET" id="filterForm">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Recherche</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bx bx-search"></i></span>
                                <input type="text" name="search" class="form-control"
                                       placeholder="Nom, email, dossard..."
                                       value="{{ $search }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Épreuve</label>
                            <select name="epreuve" class="form-select" onchange="updateEpreuveFilter()">
                                <option value="">Toutes les épreuves</option>
                                @foreach($epreuves as $epreuve)
                                    <option value="{{ $epreuve->id }}" {{ $epreuveId == $epreuve->id ? 'selected' : '' }}>
                                        {{ $epreuve->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Paiement</label>
                            <select name="payment_status" class="form-select">
                                <option value="">Tous</option>
                                <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Payé</option>
                                <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>Non payé</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tri</label>
                            <select name="sort_by" class="form-select">
                                <option value="created_at" {{ $sortBy === 'created_at' ? 'selected' : '' }}>Date d'inscription</option>
                                <option value="nom" {{ $sortBy === 'nom' ? 'selected' : '' }}>Nom</option>
                                <option value="dossard" {{ $sortBy === 'dossard' ? 'selected' : '' }}>Dossard</option>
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
                                <a href="{{ route('inscriptions.index', ['event' => $event->id, 'epreuve' => $epreuveId]) }}" class="btn btn-outline-secondary">
                                    <i class="bx bx-reset"></i>
                                </a>
                                <button type="button" class="btn btn-success" onclick="exportInscriptions()">
                                    <i class="bx bx-download"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des Inscriptions -->
        <div class="card">
            <div class="card-body">
                @if($inscriptions->count() > 0)
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Participant</th>
                                    <th>Contact</th>
                                    <th>Informations</th>
                                    <th>Épreuve</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inscriptions as $inscription)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white"
                                                         style="width: 40px; height: 40px;">
                                                        {{ strtoupper(substr($inscription->prenom, 0, 1) . substr($inscription->nom, 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">{{ $inscription->prenom }} {{ $inscription->nom }}</h6>
                                                    <p class="mb-0 text-muted small">
                                                        <i class="bx bx-id-card me-1"></i>Dossard: {{ $inscription->dossard }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <p class="mb-1">
                                                    <i class="bx bx-envelope me-1"></i>{{ $inscription->email }}
                                                </p>
                                                <p class="mb-0 text-muted small">
                                                    <i class="bx bx-phone me-1"></i>{{ $inscription->telephone }}
                                                </p>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <p class="mb-1">
                                                    <i class="bx bx-user me-1"></i>{{ $inscription->genre }}
                                                </p>
                                                <p class="mb-1 text-muted small">
                                                    <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($inscription->date_naissance)->format('d/m/Y') }}
                                                </p>
                                                <p class="mb-0 text-muted small">
                                                    <i class="bx bx-flag me-1"></i>{{ $inscription->nationalite }}
                                                </p>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <p class="mb-1">{{ $inscription->epreuve->nom }}</p>
                                                <p class="mb-0 text-muted small">
                                                    {{ \Carbon\Carbon::parse($inscription->epreuve->date_debut)->format('d/m/Y H:i') }}
                                                </p>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $hasPaidPayment = $inscription->paiements()->where('statut', 'completed')->exists();
                                            @endphp
                                            @if($hasPaidPayment)
                                                <span class="badge bg-success">Payé</span>
                                            @else
                                                <span class="badge bg-warning">En attente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.inscriptions.edit', ['event' => $event->id, 'epreuve' => $inscription->epreuve_id, 'inscription' => $inscription->id]) }}"
                                                   class="btn btn-sm btn-outline-warning"
                                                   title="Modifier">
                                                    <i class="bx bx-edit"></i>
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Supprimer"
                                                        onclick="confirmDelete('{{ $inscription->id }}', '{{ $inscription->prenom }} {{ $inscription->nom }}', '{{ $inscription->dossard }}')">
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
                                Affichage de {{ $inscriptions->firstItem() }} à {{ $inscriptions->lastItem() }}
                                sur {{ $inscriptions->total() }} inscriptions
                            </p>
                        </div>
                        <div>
                            {{ $inscriptions->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="bx bx-group display-4 text-muted"></i>
                        </div>
                        <h5 class="text-muted">Aucune inscription trouvée</h5>
                        <p class="text-muted">
                            @if($search || $paymentStatus)
                                Aucune inscription ne correspond à vos critères de recherche.
                                <br>
                                <a href="{{ route('inscriptions.index', ['event' => $event->id, 'epreuve' => $epreuveId]) }}" class="btn btn-outline-primary mt-2">
                                    <i class="bx bx-reset me-1"></i>Réinitialiser les filtres
                                </a>
                            @else
                                Aucune inscription n'a encore été enregistrée pour cet événement.
                                <br>
                                <a href="{{ route('admin.inscriptions.create', ['event' => $event->id, 'epreuve' => $epreuveId ?? $epreuves->first()->id ?? '']) }}" class="btn btn-primary mt-2">
                                    <i class="bx bx-plus me-1"></i>Ajouter une inscription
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
                <p>Êtes-vous sûr de vouloir supprimer l'inscription de <strong id="participantName"></strong> (dossard <strong id="participantDossard"></strong>) ?</p>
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
    function confirmDelete(inscriptionId, participantName, dossard) {
        document.getElementById('participantName').textContent = participantName;
        document.getElementById('participantDossard').textContent = dossard;
        document.getElementById('deleteForm').action = `/admin/inscriptions/{{ $event->id }}/${inscriptionId}/destroy`;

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
    document.querySelectorAll('select[name="payment_status"], select[name="sort_by"]').forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });

    // Fonction pour mettre à jour le filtre d'épreuve
    function updateEpreuveFilter() {
        const epreuveSelect = document.querySelector('select[name="epreuve"]');
        const currentUrl = new URL(window.location);

        if (epreuveSelect.value) {
            currentUrl.searchParams.set('epreuve', epreuveSelect.value);
        } else {
            currentUrl.searchParams.delete('epreuve');
        }

        window.location.href = currentUrl.toString();
    }

    // Fonction d'export
    function exportInscriptions() {
        const currentUrl = new URL(window.location);
        currentUrl.searchParams.set('export', 'csv');
        window.location.href = currentUrl.toString();
    }
</script>
@endpush
