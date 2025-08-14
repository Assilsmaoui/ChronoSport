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
                        <li class="breadcrumb-item active" aria-current="page">Événements</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('admin.event.create') }}" class="btn btn-primary radius-30 mt-2 mt-lg-0">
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
                        <i class="bx bx-calendar me-2"></i>Gestion des Événements
                    </h5>
                </div>

                <!-- Filtres -->
                <form action="{{ route('admin.event.index') }}" method="GET" id="filterForm">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Recherche</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bx bx-search"></i></span>
                                <input type="text" name="search" class="form-control"
                                       placeholder="Nom, ville, type, description..."
                                       value="{{ $search }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                <option value="">Tous</option>
                                <option value="upcoming" {{ $status === 'upcoming' ? 'selected' : '' }}>À venir</option>
                                <option value="ongoing" {{ $status === 'ongoing' ? 'selected' : '' }}>En cours</option>
                                <option value="past" {{ $status === 'past' ? 'selected' : '' }}>Terminés</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="">Tous types</option>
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
                        <div class="col-md-2">
                            <label class="form-label">Ordre</label>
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
                                <a href="{{ route('admin.event.index') }}" class="btn btn-outline-secondary">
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

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Ville</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>View Details</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($evenements as $event)
                        @if($event->id)  <!-- Check if the event has an ID -->
                            <tr>
                                <td><strong>#{{ $loop->iteration }}</strong></td>
                                <td>{{ $event->nom }}</td>
                                <td>{{ $event->ville }}</td>
                                <td>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</td>
                                <td>{{ $event->type }}</td>
                                <td>
                                    <a href="{{ route('admin.template', $event->id) }}" class="btn btn-info px-4 radius-30">
                                        <i class="bx bx-show"></i> Afficher
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.event.edit', $event->id) }}" class="btn btn-sm btn-warning radius-30 px-3">
                                            <i class="bx bxs-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.event.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger radius-30 px-3">
                                                <i class="bx bxs-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @endforeach

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        <!-- End Events Table -->

    </div>
</div>

@section('scripts')
<script>
    // Listen for the input event on the search input
    document.getElementById('searchInput').addEventListener('input', function() {
        document.getElementById('searchForm').submit();
    });
</script>
@endsection

@endsection
