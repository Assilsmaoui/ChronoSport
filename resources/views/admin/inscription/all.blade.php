@php
    $currentUrl = request()->url();
@endphp
@extends('admin.template')

@section('contenu')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Gestion</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Toutes les Inscriptions</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="card">
            <div class="card-body">
                <div class="d-lg-flex align-items-center mb-4 gap-3">
                    <div class="row flex-grow-1">
                <div class="col-md-3">
                    @if(request('event_id') || (isset($selectedEvent) && $selectedEvent))
                        @php
                            // Récupérer l'événement sélectionné
                            $currentEvent = null;
                            if(isset($selectedEvent)) {
                                $currentEvent = $selectedEvent;
                            } elseif(request('event_id')) {
                                $currentEvent = $events->find(request('event_id'));
                            }
                        @endphp

                        @if($currentEvent)
                            <!-- Événement fixe et non modifiable -->
                            <div class="input-group">
                                <span class="input-group-text bg-info text-white">
                                    <i class="bx bx-calendar"></i>
                                </span>
                                <input type="text" class="form-control bg-light"
                                       value="{{ $currentEvent->nom }}"
                                       readonly
                                       title="Événement sélectionné : {{ $currentEvent->nom }}">
                                <input type="hidden" name="event_id" value="{{ $currentEvent->id }}">
                                <a href="{{ route('admin.inscriptions.index') }}"
                                   class="btn btn-outline-secondary"
                                   title="Voir tous les événements">
                                    <i class="bx bx-x"></i>
                                </a>
                            </div>
                            <small class="text-muted">
                                <i class="bx bx-info-circle"></i>
                                Événement fixé. <a href="{{ route('admin.inscriptions.index') }}">Voir tous les événements</a>
                            </small>
                        @endif
                    @else
                        <!-- Liste déroulante normale pour tous les événements -->
                        <select class="form-select" id="filter_event" name="event_id">
                            <option value="">Tous les événements</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->nom }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                        <div class="col-md-3">
                            <select class="form-select" id="filter_epreuve" name="epreuve_id">
                                <option value="">Toutes les épreuves</option>
                                <!-- Les épreuves seront ajoutées dynamiquement par JavaScript -->
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="position-relative">
                                <input type="text" class="form-control ps-5 radius-30" placeholder="Rechercher une inscription..." id="searchInput">
                                <span class="position-absolute top-50 product-show translate-middle-y"><i class="bx bx-search"></i></span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-primary" onclick="applyFilters()">
                                    <i class="bx bx-filter"></i> Filtrer
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                                    <i class="bx bx-reset"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="ms-auto d-flex gap-2 align-items-center">
                        <span class="badge bg-primary">{{ $inscriptions->total() }} inscriptions</span>
                        <button type="button" class="btn btn-primary radius-30" data-bs-toggle="modal" data-bs-target="#addInscriptionModal">
                            <i class="bx bxs-plus-square"></i> Nouvelle Inscription
                        </button>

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

                <div class="table-responsive">
                    <table class="table mb-0" id="inscriptionsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Dossard</th>
                                <th>Participant</th>
                                <th>Contact</th>
                                <th>Événement</th>
                                <th>Épreuve</th>
                                <th>Date Inscription</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inscriptions as $inscription)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ms-2">
                                                <h6 class="mb-0 font-14">#{{ $inscription->dossard }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <p class="mb-0">{{ $inscription->nom }} {{ $inscription->prenom }}</p>
                                            <p class="mb-0 text-muted small">
                                                @if($inscription->date_naissance)
                                                    {{ \Carbon\Carbon::parse($inscription->date_naissance)->age }} ans
                                                @endif
                                                @if($inscription->genre)
                                                    • {{ $inscription->genre }}
                                                @endif
                                            </p>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <p class="mb-0 small">{{ $inscription->email }}</p>
                                            @if($inscription->telephone)
                                                <p class="mb-0 text-muted small">{{ $inscription->telephone }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <p class="mb-1 fw-bold">{{ $inscription->epreuve->evenement->nom }}</p>
                                            <p class="mb-0 text-muted small">
                                                <i class="bx bx-calendar me-1"></i>
                                                {{ \Carbon\Carbon::parse($inscription->epreuve->evenement->date)->format('d/m/Y') }}
                                            </p>
                                            <p class="mb-0 text-muted small">
                                                <i class="bx bx-map me-1"></i>
                                                {{ $inscription->epreuve->evenement->ville }}
                                            </p>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <p class="mb-1">{{ $inscription->epreuve->nom }}</p>
                                            <p class="mb-0 text-muted small">
                                                {{ \Carbon\Carbon::parse($inscription->epreuve->date_debut)->format('d/m/Y H:i') }}
                                            </p>
                                            <p class="mb-0 text-primary small fw-bold">
                                                {{ number_format($inscription->epreuve->tarif, 2) }} TND
                                            </p>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted small">
                                            {{ $inscription->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">Inscrit</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-warning edit-inscription-btn"
                                                    title="Modifier"
                                                    data-inscription-id="{{ $inscription->id }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editInscriptionModal">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                            <a href="{{ route('inscriptions.index', ['event' => $inscription->epreuve->evenement->id, 'epreuve' => $inscription->epreuve_id]) }}"
                                               class="btn btn-sm btn-outline-info"
                                               title="Voir l'événement">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-danger delete-inscription-btn"
                                                    title="Supprimer"
                                                    data-inscription-id="{{ $inscription->id }}"
                                                    data-inscription-name="{{ $inscription->nom }} {{ $inscription->prenom }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteInscriptionModal">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="bx bx-user-x display-4 text-muted mb-3"></i>
                                            <p class="text-muted">Aucune inscription trouvée.</p>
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
                        {{ $inscriptions->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajouter Inscription -->
<div class="modal fade" id="addInscriptionModal" tabindex="-1" aria-labelledby="addInscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addInscriptionModalLabel">Nouvelle Inscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addInscriptionForm" method="POST" action="{{ route('admin.inscriptions.store.direct') }}">
                @csrf
                <div class="modal-body">
                    @if(isset($modalMode) && $modalMode === 'event' && isset($selectedEvent))
                        <!-- Mode événement : Événement pré-sélectionné (non modifiable) -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="bx bx-info-circle me-2"></i>
                                    <div>
                                        <strong>Événement sélectionné :</strong> {{ $selectedEvent->nom }}
                                        <br>
                                        <small class="text-muted">
                                            <i class="bx bx-map me-1"></i>{{ $selectedEvent->ville }} •
                                            <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($selectedEvent->date)->format('d/m/Y') }}
                                        </small>
                                    </div>
                                </div>
                                <input type="hidden" name="event_id" value="{{ $selectedEvent->id }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="add_epreuve_id" class="form-label">Épreuve *</label>
                                    <select class="form-select" id="add_epreuve_id" name="epreuve_id" required>
                                        <option value="">Sélectionner une épreuve</option>
                                        @foreach($selectedEvent->epreuves as $epreuve)
                                            <option value="{{ $epreuve->id }}">
                                                {{ $epreuve->nom }} - {{ \Carbon\Carbon::parse($epreuve->date_debut)->format('d/m/Y H:i') }}
                                                ({{ number_format($epreuve->tarif, 2) }} TND)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Mode normal : choix événement + épreuve -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="add_event_id" class="form-label">Événement *</label>
                                    <select class="form-select" id="add_event_id" name="event_id" required>
                                        <option value="">Sélectionner un événement</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="add_epreuve_id" class="form-label">Épreuve *</label>
                                    <select class="form-select" id="add_epreuve_id" name="epreuve_id" required>
                                        <option value="">Sélectionner une épreuve</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="add_nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="add_nom" name="nom">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="add_prenom" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="add_prenom" name="prenom">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="add_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="add_email" name="email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="add_telephone" class="form-label">Téléphone</label>
                                <input type="text" class="form-control" id="add_telephone" name="telephone">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="add_date_naissance" class="form-label">Date de naissance</label>
                                <input type="date" class="form-control" id="add_date_naissance" name="date_naissance">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="add_genre" class="form-label">Genre</label>
                                <select class="form-select" id="add_genre" name="genre">
                                    <option value="">Sélectionner</option>
                                    <option value="Homme">Homme</option>
                                    <option value="Femme">Femme</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="add_dossard" class="form-label">Dossard</label>
                                <input type="number" class="form-control" id="add_dossard" name="dossard" placeholder="Auto-généré si vide">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="add_cin" class="form-label">CIN</label>
                                <input type="text" class="form-control" id="add_cin" name="cin">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="add_nationalite" class="form-label">Nationalité</label>
                                <input type="text" class="form-control" id="add_nationalite" name="nationalite">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="add_club" class="form-label">Club</label>
                        <input type="text" class="form-control" id="add_club" name="club">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter l'inscription</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Modifier Inscription -->
<div class="modal fade" id="editInscriptionModal" tabindex="-1" aria-labelledby="editInscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editInscriptionModalLabel">Modifier l'inscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editInscriptionForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_nom" class="form-label">Nom *</label>
                                <input type="text" class="form-control" id="edit_nom" name="nom" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_prenom" class="form-label">Prénom *</label>
                                <input type="text" class="form-control" id="edit_prenom" name="prenom" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_telephone" class="form-label">Téléphone</label>
                                <input type="text" class="form-control" id="edit_telephone" name="telephone">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_date_naissance" class="form-label">Date de naissance</label>
                                <input type="date" class="form-control" id="edit_date_naissance" name="date_naissance">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_genre" class="form-label">Genre</label>
                                <select class="form-select" id="edit_genre" name="genre">
                                    <option value="">Sélectionner</option>
                                    <option value="Homme">Homme</option>
                                    <option value="Femme">Femme</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="edit_dossard" class="form-label">Dossard</label>
                                <input type="number" class="form-control" id="edit_dossard" name="dossard">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_cin" class="form-label">CIN</label>
                                <input type="text" class="form-control" id="edit_cin" name="cin">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_nationalite" class="form-label">Nationalité</label>
                                <input type="text" class="form-control" id="edit_nationalite" name="nationalite">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_club" class="form-label">Club</label>
                        <input type="text" class="form-control" id="edit_club" name="club">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning">Modifier l'inscription</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Supprimer Inscription -->
<div class="modal fade" id="deleteInscriptionModal" tabindex="-1" aria-labelledby="deleteInscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteInscriptionModalLabel">Supprimer l'inscription</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteInscriptionForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer l'inscription de <strong id="deleteInscriptionName"></strong> ?</p>
                    <p class="text-danger"><small>Cette action est irréversible.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Données des épreuves pour le filtrage dynamique
const epreuvesData = @json($epreuves->map(function($epreuve) {
    return [
        'id' => $epreuve->id,
        'nom' => $epreuve->nom,
        'evenement_id' => $epreuve->evenement_id
    ];
}));

// Fonction pour filtrer dynamiquement les épreuves selon l'événement
function updateEpreuvesList() {
    // Récupérer l'ID de l'événement (soit depuis le select, soit depuis le champ caché)
    const eventSelect = document.getElementById('filter_event');
    const eventHidden = document.querySelector('input[name="event_id"]');
    const eventId = eventSelect ? eventSelect.value : (eventHidden ? eventHidden.value : '');
    const epreuveSelect = document.getElementById('filter_epreuve');

    // Récupérer l'épreuve actuellement sélectionnée (depuis l'URL ou la sélection)
    const urlParams = new URLSearchParams(window.location.search);
    const currentEpreuveId = urlParams.get('epreuve_id') || epreuveSelect.value;

    // Vider la liste des épreuves
    epreuveSelect.innerHTML = '<option value="">Toutes les épreuves</option>';

    // Filtrer et ajouter les épreuves selon l'événement sélectionné
    let filteredEpreuves = epreuvesData;
    if (eventId) {
        filteredEpreuves = epreuvesData.filter(epreuve => epreuve.evenement_id == eventId);
    }

    // Ajouter les épreuves filtrées
    filteredEpreuves.forEach(epreuve => {
        const option = document.createElement('option');
        option.value = epreuve.id;
        option.textContent = epreuve.nom;

        // Restaurer la sélection si elle est encore valide
        if (epreuve.id == currentEpreuveId) {
            option.selected = true;
        }

        epreuveSelect.appendChild(option);
    });

    // Si l'épreuve sélectionnée n'est plus valide, la réinitialiser
    if (currentEpreuveId && !filteredEpreuves.find(e => e.id == currentEpreuveId)) {
        epreuveSelect.value = '';
    }
}

// Fonction pour appliquer les filtres
function applyFilters() {
    // Récupérer l'ID de l'événement (soit depuis le select, soit depuis le champ caché)
    const eventSelect = document.getElementById('filter_event');
    const eventHidden = document.querySelector('input[name="event_id"]');
    const eventId = eventSelect ? eventSelect.value : (eventHidden ? eventHidden.value : '');
    const epreuveId = document.getElementById('filter_epreuve').value;

    // Construire l'URL avec les paramètres
    const url = new URL(window.location.href);
    url.search = ''; // Réinitialiser les paramètres

    if (eventId) {
        url.searchParams.set('event_id', eventId);
    }
    if (epreuveId) {
        url.searchParams.set('epreuve_id', epreuveId);
    }

    // Rediriger vers la nouvelle URL
    window.location.href = url.toString();
}

// Fonction pour réinitialiser les filtres
function resetFilters() {
    const eventSelect = document.getElementById('filter_event');
    if (eventSelect) {
        eventSelect.value = '';
    }
    document.getElementById('filter_epreuve').value = '';
    updateEpreuvesList();
    window.location.href = '{{ route("admin.inscriptions.index") }}';
}

document.addEventListener('DOMContentLoaded', function() {
    // Initialiser la liste des épreuves au chargement
    updateEpreuvesList();

    // Ajouter l'événement de changement sur la sélection d'événement (si elle existe)
    const eventSelect = document.getElementById('filter_event');
    if (eventSelect) {
        eventSelect.addEventListener('change', function() {
            updateEpreuvesList();
        });
    }

    // Recherche en temps réel dans le tableau
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('inscriptionsTable');

    if (table && searchInput) {
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const text = row.textContent || row.innerText;

                if (text.toLowerCase().indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    }

    // Vérifier si nous sommes dans le contexte d'un événement spécifique
    const isEventContext = {{ (isset($modalMode) && $modalMode === 'event') ? 'true' : 'false' }};

    if (!isEventContext) {
        // Mode normal : charger les événements pour le modal d'ajout
        loadEvents();

        // Gestion du changement d'événement pour charger les épreuves
        const eventSelect = document.getElementById('add_event_id');
        if (eventSelect) {
            eventSelect.addEventListener('change', function() {
                const eventId = this.value;
                if (eventId) {
                    loadEpreuves(eventId, 'add_epreuve_id');
                } else {
                    document.getElementById('add_epreuve_id').innerHTML = '<option value="">Sélectionner une épreuve</option>';
                }
            });
        }
    } else {
        // Mode événement pré-sélectionné : les épreuves sont déjà chargées dans le HTML
        console.log('Mode événement pré-sélectionné activé');
    }

    // Gestion du bouton modifier
    document.querySelectorAll('.edit-inscription-btn').forEach(button => {
        button.addEventListener('click', function() {
            const inscriptionId = this.getAttribute('data-inscription-id');
            loadInscriptionData(inscriptionId);
        });
    });

    // Gestion du bouton supprimer
    document.querySelectorAll('.delete-inscription-btn').forEach(button => {
        button.addEventListener('click', function() {
            const inscriptionId = this.getAttribute('data-inscription-id');
            const inscriptionName = this.getAttribute('data-inscription-name');

            document.getElementById('deleteInscriptionName').textContent = inscriptionName;
            document.getElementById('deleteInscriptionForm').action = `/admin/inscriptions/${inscriptionId}/delete`;
        });
    });

    // Validation du formulaire d'ajout
    document.getElementById('addInscriptionForm').addEventListener('submit', function(e) {
        const epreuveId = document.getElementById('add_epreuve_id').value;
        if (!epreuveId) {
            e.preventDefault();
            alert('Veuillez sélectionner une épreuve.');
            return false;
        }

        // Validation supplémentaire pour le mode normal (avec sélection d'événement)
        if (!isEventContext) {
            const eventId = document.getElementById('add_event_id').value;
            if (!eventId) {
                e.preventDefault();
                alert('Veuillez sélectionner un événement.');
                return false;
            }
        }
    });
});

// Fonction pour charger les événements (seulement en mode normal)
function loadEvents() {
    const select = document.getElementById('add_event_id');
    if (!select) return; // Pas de sélecteur d'événement en mode événement pré-sélectionné

    fetch('/api/events')
        .then(response => response.json())
        .then(events => {
            select.innerHTML = '<option value="">Sélectionner un événement</option>';
            events.forEach(event => {
                select.innerHTML += `<option value="${event.id}">${event.nom}</option>`;
            });
        })
        .catch(error => console.error('Erreur lors du chargement des événements:', error));
}

// Fonction pour charger les épreuves d'un événement
function loadEpreuves(eventId, selectId) {
    fetch(`/api/events/${eventId}/epreuves`)
        .then(response => response.json())
        .then(epreuves => {
            const select = document.getElementById(selectId);
            select.innerHTML = '<option value="">Sélectionner une épreuve</option>';
            epreuves.forEach(epreuve => {
                select.innerHTML += `<option value="${epreuve.id}">${epreuve.nom}</option>`;
            });
        })
        .catch(error => console.error('Erreur lors du chargement des épreuves:', error));
}

// Fonction pour charger les données d'une inscription
function loadInscriptionData(inscriptionId) {
    fetch(`/api/inscriptions/${inscriptionId}`)
        .then(response => response.json())
        .then(inscription => {
            document.getElementById('edit_nom').value = inscription.nom || '';
            document.getElementById('edit_prenom').value = inscription.prenom || '';
            document.getElementById('edit_email').value = inscription.email || '';
            document.getElementById('edit_telephone').value = inscription.telephone || '';
            document.getElementById('edit_date_naissance').value = inscription.date_naissance || '';
            document.getElementById('edit_genre').value = inscription.genre || '';
            document.getElementById('edit_dossard').value = inscription.dossard || '';
            document.getElementById('edit_cin').value = inscription.cin || '';
            document.getElementById('edit_nationalite').value = inscription.nationalite || '';
            document.getElementById('edit_club').value = inscription.club || '';

            document.getElementById('editInscriptionForm').action = `/admin/inscriptions/${inscriptionId}/update`;
        })
        .catch(error => console.error('Erreur lors du chargement de l\'inscription:', error));
}
</script>
@endsection
