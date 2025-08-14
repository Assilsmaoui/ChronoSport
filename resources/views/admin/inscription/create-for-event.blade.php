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
                        <li class="breadcrumb-item"><a href="{{ route('admin.inscriptions.index') }}">Inscriptions</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Nouvelle Inscription</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-xl-9 mx-auto">
                <div class="card border-top border-0 border-4 border-primary">
                    <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                            <div><i class="bx bx-user-plus me-1 font-22 text-primary"></i></div>
                            <h5 class="mb-0 text-primary">Nouvelle Inscription</h5>
                        </div>
                        <hr>

                        <!-- Informations de l'événement (non modifiable) -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info d-flex align-items-center" role="alert">
                                    <i class="bx bx-info-circle me-2"></i>
                                    <div>
                                        <strong>Événement sélectionné :</strong> {{ $event->nom }}
                                        <br>
                                        <small class="text-muted">
                                            <i class="bx bx-map me-1"></i>{{ $event->ville }} • 
                                            <i class="bx bx-calendar me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Messages d'erreur -->
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Formulaire d'inscription -->
                        <form method="POST" action="{{ route('admin.inscriptions.store.direct') }}">
                            @csrf

                            <!-- Sélection de l'épreuve (obligatoire) -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="epreuve_id" class="form-label">Épreuve <span class="text-danger">*</span></label>
                                    <select class="form-select" id="epreuve_id" name="epreuve_id" required>
                                        <option value="">Sélectionner une épreuve</option>
                                        @foreach($event->epreuves as $epreuve)
                                            <option value="{{ $epreuve->id }}" {{ old('epreuve_id') == $epreuve->id ? 'selected' : '' }}>
                                                {{ $epreuve->nom }} - {{ \Carbon\Carbon::parse($epreuve->date_debut)->format('d/m/Y H:i') }}
                                                ({{ number_format($epreuve->tarif, 2) }} TND)
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">
                                        <i class="bx bx-info-circle"></i> 
                                        Seules les épreuves de l'événement "{{ $event->nom }}" sont disponibles.
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Informations du participant -->
                            <h6 class="mb-3 text-primary">
                                <i class="bx bx-user me-1"></i>Informations du Participant
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" value="{{ old('prenom') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="telephone" class="form-label">Téléphone</label>
                                    <input type="text" class="form-control" id="telephone" name="telephone" value="{{ old('telephone') }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="date_naissance" class="form-label">Date de naissance</label>
                                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="genre" class="form-label">Genre</label>
                                    <select class="form-select" id="genre" name="genre">
                                        <option value="">Sélectionner</option>
                                        <option value="Homme" {{ old('genre') == 'Homme' ? 'selected' : '' }}>Homme</option>
                                        <option value="Femme" {{ old('genre') == 'Femme' ? 'selected' : '' }}>Femme</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="dossard" class="form-label">Dossard</label>
                                    <input type="number" class="form-control" id="dossard" name="dossard" value="{{ old('dossard') }}" placeholder="Auto-généré si vide">
                                </div>
                                <div class="col-md-6">
                                    <label for="cin" class="form-label">CIN</label>
                                    <input type="text" class="form-control" id="cin" name="cin" value="{{ old('cin') }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="nationalite" class="form-label">Nationalité</label>
                                    <input type="text" class="form-control" id="nationalite" name="nationalite" value="{{ old('nationalite') }}">
                                </div>
                                <div class="col-md-12">
                                    <label for="club" class="form-label">Club</label>
                                    <input type="text" class="form-control" id="club" name="club" value="{{ old('club') }}">
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary px-5">
                                    <i class="bx bx-save me-1"></i>Enregistrer l'inscription
                                </button>
                                <a href="{{ route('admin.inscriptions.index') }}?event_id={{ $event->id }}" class="btn btn-secondary px-5">
                                    <i class="bx bx-x me-1"></i>Annuler
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Autres épreuves disponibles -->
        @if($event->epreuves->count() > 1)
        <div class="row mt-4">
            <div class="col-xl-9 mx-auto">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="bx bx-list-ul me-1"></i>Épreuves de cet événement
                        </h6>
                        <div class="row">
                            @foreach($event->epreuves as $epreuve)
                            <div class="col-md-6 mb-3">
                                <div class="card border">
                                    <div class="card-body p-3">
                                        <h6 class="card-title mb-1">{{ $epreuve->nom }}</h6>
                                        <p class="card-text small text-muted mb-2">
                                            <i class="bx bx-time me-1"></i>{{ \Carbon\Carbon::parse($epreuve->date_debut)->format('d/m/Y H:i') }}
                                            <br>
                                            <i class="bx bx-money me-1"></i>{{ number_format($epreuve->tarif, 2) }} TND
                                            <br>
                                            <i class="bx bx-user me-1"></i>{{ $epreuve->inscriptions->count() }} inscriptions
                                        </p>
                                        <a href="{{ route('admin.inscriptions.index') }}?event_id={{ $event->id }}&epreuve_id={{ $epreuve->id }}" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="bx bx-show me-1"></i>Voir les inscriptions
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus sur la sélection d'épreuve
    document.getElementById('epreuve_id').focus();
    
    // Validation côté client
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const epreuveId = document.getElementById('epreuve_id').value;
        
        if (!epreuveId) {
            e.preventDefault();
            alert('Veuillez sélectionner une épreuve.');
            document.getElementById('epreuve_id').focus();
            return false;
        }
    });
    
    // Afficher les détails de l'épreuve sélectionnée
    document.getElementById('epreuve_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            // Optionnel : afficher plus d'informations sur l'épreuve sélectionnée
            console.log('Épreuve sélectionnée:', selectedOption.text);
        }
    });
});
</script>
@endsection
