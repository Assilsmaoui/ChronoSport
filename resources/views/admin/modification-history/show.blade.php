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
                        <li class="breadcrumb-item active" aria-current="page">Détails</li>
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
                                <h4 class="mb-0">Détails de la modification</h4>
                                <p class="mb-0 text-muted">{{ $modification->created_at->format('d/m/Y à H:i:s') }}</p>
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

        <!-- Informations générales -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informations générales</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Utilisateur :</strong></td>
                                <td>{{ $modification->user_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Rôle :</strong></td>
                                <td>
                                    <span class="badge bg-primary">{{ ucfirst($modification->user_role) }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Action :</strong></td>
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
                            </tr>
                            <tr>
                                <td><strong>Type d'objet :</strong></td>
                                <td>{{ class_basename($modification->model_type) }}</td>
                            </tr>
                            <tr>
                                <td><strong>ID de l'objet :</strong></td>
                                <td>{{ $modification->model_id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Date/Heure :</strong></td>
                                <td>{{ $modification->created_at->format('d/m/Y à H:i:s') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informations techniques</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Adresse IP :</strong></td>
                                <td>{{ $modification->ip_address ?? 'Non disponible' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Navigateur :</strong></td>
                                <td>
                                    <small>{{ Str::limit($modification->user_agent ?? 'Non disponible', 50) }}</small>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Description :</strong></td>
                                <td>{{ $modification->description }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Changements détaillés -->
        @if($modification->action == 'update' && $modification->old_values && $modification->new_values)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Changements détaillés</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Champ</th>
                                        <th>Ancienne valeur</th>
                                        <th>Nouvelle valeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $changes = $modification->getFormattedChanges();
                                    @endphp
                                    @forelse($changes as $field => $change)
                                    <tr>
                                        <td><strong>{{ ucfirst(str_replace('_', ' ', $field)) }}</strong></td>
                                        <td>
                                            <span class="text-danger">
                                                {{ is_array($change['old']) ? json_encode($change['old']) : ($change['old'] ?? 'Vide') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-success">
                                                {{ is_array($change['new']) ? json_encode($change['new']) : ($change['new'] ?? 'Vide') }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4">
                                            <p class="text-muted">Aucun changement détaillé disponible</p>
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
        @endif

        <!-- Données complètes (pour les créations et suppressions) -->
        @if(($modification->action == 'create' && $modification->new_values) || ($modification->action == 'delete' && $modification->old_values))
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            @if($modification->action == 'create')
                                Données créées
                            @else
                                Données supprimées
                            @endif
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Champ</th>
                                        <th>Valeur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $data = $modification->action == 'create' ? $modification->new_values : $modification->old_values;
                                    @endphp
                                    @if($data)
                                        @foreach($data as $field => $value)
                                        <tr>
                                            <td><strong>{{ ucfirst(str_replace('_', ' ', $field)) }}</strong></td>
                                            <td>
                                                @if(is_array($value))
                                                    <pre>{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                                @else
                                                    {{ $value ?? 'Vide' }}
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
