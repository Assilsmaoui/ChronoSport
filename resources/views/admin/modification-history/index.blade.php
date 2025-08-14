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
                        <li class="breadcrumb-item active" aria-current="page">Historique des modifications</li>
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
                                <h4 class="mb-0">Historique des modifications</h4>
                                <p class="mb-0 text-muted">Suivi de toutes les modifications effectuées</p>
                            </div>
                            <div>
                                <a href="{{ route('admin.modification-history.export', request()->query()) }}" 
                                   class="btn btn-success">
                                    <i class="bx bx-download me-1"></i>Exporter CSV
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.modification-history.index') }}">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Type d'objet</label>
                                    <select name="model_type" class="form-select">
                                        <option value="">Tous</option>
                                        @foreach($modelTypes as $type)
                                        <option value="{{ $type }}" {{ request('model_type') == $type ? 'selected' : '' }}>
                                            {{ class_basename($type) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Action</label>
                                    <select name="action" class="form-select">
                                        <option value="">Toutes</option>
                                        @foreach($actions as $action)
                                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                            {{ ucfirst($action) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Utilisateur</label>
                                    <select name="user_id" class="form-select">
                                        <option value="">Tous</option>
                                        @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->prenom }} {{ $user->nom }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Date début</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Date fin</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bx bx-search me-1"></i>Filtrer
                                    </button>
                                    <a href="{{ route('admin.modification-history.index') }}" class="btn btn-secondary">
                                        <i class="bx bx-refresh me-1"></i>Réinitialiser
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des modifications -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date/Heure</th>
                                        <th>Utilisateur</th>
                                        <th>Action</th>
                                        <th>Objet</th>
                                        <th>Description</th>
                                        <th>IP</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($modifications as $modification)
                                    <tr>
                                        <td>
                                            <small>{{ $modification->created_at->format('d/m/Y') }}</small><br>
                                            <small class="text-muted">{{ $modification->created_at->format('H:i:s') }}</small>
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
                                        <td>
                                            <strong>{{ class_basename($modification->model_type) }}</strong><br>
                                            <small class="text-muted">ID: {{ $modification->model_id }}</small>
                                        </td>
                                        <td>
                                            <div style="max-width: 300px;">
                                                {{ Str::limit($modification->description, 100) }}
                                            </div>
                                        </td>
                                        <td>
                                            <small>{{ $modification->ip_address }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.modification-history.show', $modification->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-show"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="bx bx-info-circle fs-1 text-muted"></i>
                                            <p class="mt-2 text-muted">Aucune modification trouvée</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $modifications->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
