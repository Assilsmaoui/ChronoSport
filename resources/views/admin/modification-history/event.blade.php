@extends('admin.template')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Administration</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.modification-history.index') }}">Historique</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $event->nom }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Header -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h4 class="mb-0">Historique : {{ $event->nom }}</h4>
                                <p class="mb-0 text-muted">{{ $event->ville }} - {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <a href="{{ route('admin.modification-history.index') }}" class="btn btn-secondary">
                                    <i class="bx bx-arrow-back me-1"></i>Retour
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-primary">{{ $eventHistory->count() }}</h3>
                        <p class="mb-0">Modifications de l'événement</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-success">{{ $inscriptionHistory->count() }}</h3>
                        <p class="mb-0">Modifications des inscriptions</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <h3 class="text-info">{{ $eventHistory->count() + $inscriptionHistory->count() }}</h3>
                        <p class="mb-0">Total des modifications</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglets -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="historyTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="event-tab" data-bs-toggle="tab" data-bs-target="#event" type="button" role="tab">
                                    <i class="bx bx-calendar me-1"></i>Événement ({{ $eventHistory->count() }})
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="inscriptions-tab" data-bs-toggle="tab" data-bs-target="#inscriptions" type="button" role="tab">
                                    <i class="bx bx-user me-1"></i>Inscriptions ({{ $inscriptionHistory->count() }})
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content mt-3" id="historyTabsContent">
                            <!-- Onglet Événement -->
                            <div class="tab-pane fade show active" id="event" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date/Heure</th>
                                                <th>Utilisateur</th>
                                                <th>Action</th>
                                                <th>Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($eventHistory as $modification)
                                            <tr>
                                                <td>
                                                    <small>{{ $modification->created_at->format('d/m/Y H:i:s') }}</small>
                                                </td>
                                                <td>
                                                    <strong>{{ $modification->user_name }}</strong><br>
                                                    <small class="text-muted">{{ ucfirst($modification->user_role) }}</small>
                                                </td>
                                                <td>
                                                    @if($modification->action == 'create')
                                                        <span class="badge bg-success">Création</span>
                                                    @elseif($modification->action == 'update')
                                                        <span class="badge bg-warning">Modification</span>
                                                    @elseif($modification->action == 'delete')
                                                        <span class="badge bg-danger">Suppression</span>
                                                    @else
                                                        <span class="badge bg-info">{{ ucfirst($modification->action) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $modification->description }}</td>
                                                <td>
                                                    <a href="{{ route('admin.modification-history.show', $modification->id) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="bx bx-show"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    <p class="text-muted">Aucune modification de l'événement</p>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Onglet Inscriptions -->
                            <div class="tab-pane fade" id="inscriptions" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date/Heure</th>
                                                <th>Utilisateur</th>
                                                <th>Action</th>
                                                <th>Inscription ID</th>
                                                <th>Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($inscriptionHistory as $modification)
                                            <tr>
                                                <td>
                                                    <small>{{ $modification->created_at->format('d/m/Y H:i:s') }}</small>
                                                </td>
                                                <td>
                                                    <strong>{{ $modification->user_name }}</strong><br>
                                                    <small class="text-muted">{{ ucfirst($modification->user_role) }}</small>
                                                </td>
                                                <td>
                                                    @if($modification->action == 'create')
                                                        <span class="badge bg-success">Création</span>
                                                    @elseif($modification->action == 'update')
                                                        <span class="badge bg-warning">Modification</span>
                                                    @elseif($modification->action == 'delete')
                                                        <span class="badge bg-danger">Suppression</span>
                                                    @else
                                                        <span class="badge bg-info">{{ ucfirst($modification->action) }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $modification->model_id }}</td>
                                                <td>{{ $modification->description }}</td>
                                                <td>
                                                    <a href="{{ route('admin.modification-history.show', $modification->id) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="bx bx-show"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <p class="text-muted">Aucune modification d'inscription</p>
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
            </div>
        </div>
    </div>
</div>
@endsection
