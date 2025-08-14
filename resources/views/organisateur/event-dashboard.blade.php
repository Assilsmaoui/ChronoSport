@extends('organisateur.template')

@section('contenu')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Tableau de bord</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('organisateur.template') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('organisateur.events.index') }}">Événements</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $event->nom }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <!-- En-tête de l'événement -->
        <div class="row">
            <div class="col-12">
                <div class="card border-top border-0 border-4 border-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h4 class="mb-2">
                                    <i class="bx bx-calendar text-primary me-2"></i>{{ $event->nom }}
                                </h4>
                                <p class="text-muted mb-0">
                                    <i class="bx bx-map me-1"></i>{{ $event->ville }} • 
                                    <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }} • 
                                    <i class="bx bx-time me-1"></i>{{ \Carbon\Carbon::parse($event->heure)->format('H:i') }}
                                </p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-{{ $event->statut === 'actif' ? 'success' : 'secondary' }} fs-6">
                                    {{ ucfirst($event->statut) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques principales -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
            <div class="col">
                <div class="card radius-10 border-start border-0 border-4 border-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <p class="mb-0 text-secondary">Total Inscriptions</p>
                                <h4 class="my-1 text-info">{{ $stats['total_inscriptions'] }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $stats['inscriptions_payees'] }}</span> payées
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
                                <h4 class="my-1 text-danger">{{ $stats['total_epreuves'] }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $stats['total_epreuves'] }}</span> configurées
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
                                <p class="mb-0 text-secondary">Revenus</p>
                                <h4 class="my-1 text-success">{{ number_format($stats['revenus_total'], 2) }} TND</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $stats['inscriptions_payees'] }}</span> paiements
                                </p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
                                <i class="bx bx-money"></i>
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
                                <p class="mb-0 text-secondary">Sponsors</p>
                                <h4 class="my-1 text-warning">{{ $stats['total_sponsors'] }}</h4>
                                <p class="mb-0 font-13">
                                    <span class="text-success">{{ $stats['total_sponsors'] }}</span> partenaires
                                </p>
                            </div>
                            <div class="widgets-icons-2 rounded-circle bg-gradient-blooker text-white ms-auto">
                                <i class="bx bx-building-house"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->

        <!-- Statistiques par épreuve -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div>
                                <h5 class="mb-0">Statistiques par Épreuve</h5>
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
                                        <th>Payées</th>
                                        <th>Revenus</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($epreuvesStats as $epreuveStats)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ms-2">
                                                        <h6 class="mb-0 font-14">{{ $epreuveStats['nom'] }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($epreuveStats['date_debut'])->format('d/m/Y H:i') }}</td>
                                            <td>{{ number_format($epreuveStats['tarif'], 2) }} TND</td>
                                            <td>
                                                <span class="badge bg-primary">{{ $epreuveStats['inscriptions_count'] }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">{{ $epreuveStats['inscriptions_payees'] }}</span>
                                            </td>
                                            <td>
                                                <strong>{{ number_format($epreuveStats['revenus'], 2) }} TND</strong>
                                            </td>
                                            <td>
                                                <div class="d-flex order-actions">
                                                    <a href="{{ route('organisateur.inscriptions.index') }}?event_id={{ $event->id }}&epreuve_id={{ $epreuveStats['id'] }}" 
                                                       class="btn btn-sm btn-outline-primary me-1" title="Voir inscriptions">
                                                        <i class="bx bx-list-ul"></i>
                                                    </a>
                                                    <a href="{{ route('admin.dossards.create') }}?event_id={{ $event->id }}&epreuve_id={{ $epreuveStats['id'] }}" 
                                                       class="btn btn-sm btn-outline-warning" title="Générer dossards">
                                                        <i class="bx bx-id-card"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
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

        <!-- Actions rapides -->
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

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh des statistiques toutes les 5 minutes
    setInterval(function() {
        location.reload();
    }, 300000); // 5 minutes
});
</script>
@endsection
