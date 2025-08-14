@extends('templateevent')

@section('contenu')

<!-- Hero Section avec Image de Couverture de l'Événement -->
@if($event->image_couverture)
<div class="event-hero-banner">
    <div class="hero-image-container">
        <img src="{{ asset('storage/' . $event->image_couverture) }}" 
             alt="{{ $event->nom }}" 
             class="hero-cover-image">
        <div class="hero-overlay"></div>
    </div>
    
    <!-- Informations de l'événement superposées -->
    <div class="hero-content-overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                               
                            </div>
                            <div class="col-md-7">
                                <div class="event-details">
                                    
                                </div>
                            </div>
                            <div class="col-md-3 text-end">
                                <div class="event-actions">
                                    <a href="{{ route('public.event.epreuves', $event->id) }}" 
                                       class="btn-register">
                                        <i class="fas fa-user-plus"></i>
                                        <span>S'inscrire</span>
                                    </a>
                                    <div class="event-stats">
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    
</div>
@endif

<!-- Navigation Tabs -->
<div class="event-navigation">
    <div class="container">
        <div class="nav-tabs-wrapper">
            <ul class="nav nav-tabs event-tabs" id="eventTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                        <i class="fas fa-info-circle"></i>
                        <span>Informations</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="epreuves-tab" data-bs-toggle="tab" data-bs-target="#epreuves" type="button" role="tab">
                        <i class="fas fa-running"></i>
                        <span>Épreuves</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sponsors-tab" data-bs-toggle="tab" data-bs-target="#sponsors" type="button" role="tab">
                        <i class="fas fa-handshake"></i>
                        <span>Partenaires</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="gallery-tab" data-bs-toggle="tab" data-bs-target="#gallery" type="button" role="tab">
                        <i class="fas fa-images"></i>
                        <span>Galerie</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Contenu des Tabs -->
<div class="event-content">
    <div class="container">
        <div class="tab-content" id="eventTabsContent">
            
            <!-- Tab Informations -->
            <div class="tab-pane fade show active" id="info" role="tabpanel">
                <div class="row">
                    <!-- Colonne principale -->
                    <div class="col-lg-8">
                        <!-- Statistiques -->
                       

                        <!-- Description -->
                        @if($event->description)
                        <div class="description-section">
                            <h3 class="section-title">À propos de l'événement</h3>
                            <div class="description-content">
                                <p>{{ $event->description }}</p>
                            </div>
                        </div>
                        @endif

                        <!-- Détails -->
                        <div class="details-section">
                            <h3 class="section-title">Détails de l'événement</h3>
                            <div class="details-grid">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="detail-content">
                                        <span class="detail-label">Date</span>
                                        <span class="detail-value">{{ \Carbon\Carbon::parse($event->date)->format('d F Y') }}</span>
                                    </div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="detail-content">
    <span class="detail-label">Lieu</span>
    <span class="detail-value">{{ $event->ville }}, {{ $event->pays }}</span>
                                    </div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-map"></i>
                                    </div>
                                    <div class="detail-content">
                                        <span class="detail-label">Lieu sur la carte</span>
                                        <div id="mapContainer" style="width:100%;height:300px;margin-top:10px;"></div>
                                    </div>
                                </div>
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                    <div class="detail-content">
                                        <span class="detail-label">Type</span>
                                        <span class="detail-value">{{ $event->type }}</span>
                                    </div>
                                </div>
                                @if($event->site_web)
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                    <div class="detail-content">
                                        <span class="detail-label">Site web</span>
                                        <a href="{{ $event->site_web }}" target="_blank" class="detail-link">Visiter le site</a>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4">
                        <div class="event-sidebar">
                            <!-- Actions -->
                            <div class="sidebar-section">
                                <h4 class="sidebar-title">Actions rapides</h4>
                                <div class="sidebar-actions">
                                    <a href="{{ route('public.event.epreuves', $event->id) }}" 
                                       class="btn-action-primary">
                                        <i class="fas fa-user-plus"></i>
                                        <span>S'inscrire à l'événement</span>
                                    </a>
                                    <a href="{{ route('public.events') }}" 
                                       class="btn-action-secondary">
                                        <i class="fas fa-arrow-left"></i>
                                        <span>Retour aux événements</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Informations -->
                            <div class="sidebar-section">
                                <h4 class="sidebar-title">Contact</h4>
                                <div class="sidebar-info">
                                    <div class="info-item">
                                        <span class="info-label">Organisateur</span>
                                        <span class="info-value">
                                            @if($event->organisateur)
                                                {{ $event->organisateur->nom }} {{ $event->organisateur->prenom }}
                                            @else
                                                Non défini
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Email</span>
                                        <span class="info-value">
                                            {{ $event->organisateur->email ?? 'Non défini' }}
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Téléphone</span>
                                        <span class="info-value">
                                            @if(!empty($event->organisateur->telephone))
                                                <a href="https://wa.me/216{{ ltrim($event->organisateur->telephone, '0') }}" target="_blank" style="color:inherit;text-decoration:none;">
                                                    {{ $event->organisateur->telephone }}
                                                </a>
                                            @else
                                                Non défini
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Épreuves -->
            <div class="tab-pane fade" id="epreuves" role="tabpanel">
                <div class="epreuves-section">
                    <h3 class="section-title">Épreuves disponibles</h3>
                    @if($epreuves->count() > 0)
                    <div class="row g-4">
                        @foreach($epreuves as $epreuve)
                        <div class="col-lg-6">
                            <div class="epreuve-card">
                                <div class="epreuve-header">
                                    <h4 class="epreuve-title">{{ $epreuve->nom }}</h4>
                                    <!-- <div class="epreuve-id" style="font-size:0.95rem;color:#64748b;">ID : {{ $epreuve->id }}</div> -->
                                    <span class="epreuve-price">{{ $epreuve->tarif }} DT</span>
                                </div>
                                <div class="epreuve-content">
                                    @if($epreuve->description)
                                    <p class="epreuve-description">{{ $epreuve->description }}</p>
                                    @endif
                                    <div class="epreuve-meta">
                                        <div class="meta-item">
                                            <i class="fas fa-users"></i>
                                            <span>{{ $epreuve->inscriptions->count() }} inscrits</span>
                                        </div>
                                        @if($epreuve->distance)
                                        <div class="meta-item">
                                            <i class="fas fa-route"></i>
                                            <span>{{ $epreuve->distance }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="epreuve-actions">
                                    <a href="{{ route('epreuve.bonjour', ['event' => $event->id, 'epreuve' => $epreuve->id]) }}" class="btn-epreuve"><i class="fas fa-user-plus"></i><span>Inscription individuelle</span></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="fas fa-running"></i>
                        <h4>Aucune épreuve disponible</h4>
                        <p>Les épreuves seront bientôt disponibles.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tab Sponsors -->
            <div class="tab-pane fade" id="sponsors" role="tabpanel">
                <div class="sponsors-section">
                    <h3 class="section-title">Nos partenaires</h3>
                    @if($sponsors->count() > 0)
                    <div class="row g-4">
                        @foreach($sponsors as $sponsor)
                        <div class="col-lg-4 col-md-6">
                            <div class="sponsor-card">
                                @if($sponsor->logo)
                                <div class="sponsor-logo">
                                    <img src="{{ asset('storage/' . $sponsor->logo) }}"
                                         alt="{{ $sponsor->nom }}"
                                         class="sponsor-image">
                                </div>
                                @endif
                                <div class="sponsor-content">
                                    <h4 class="sponsor-name">{{ $sponsor->nom }}</h4>
                                    @if($sponsor->description)
                                    <p class="sponsor-description">{{ $sponsor->description }}</p>
                                    @endif
                                    @if($sponsor->site_web)
                                    <a href="{{ $sponsor->site_web }}" target="_blank" class="sponsor-link">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>Visiter le site</span>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="fas fa-handshake"></i>
                        <h4>Aucun partenaire</h4>
                        <p>Les partenaires seront bientôt annoncés.</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tab Galerie -->
            <div class="tab-pane fade" id="gallery" role="tabpanel">
                <div class="gallery-section">
                    <h3 class="section-title">Galerie photos</h3>
                    <div class="gallery-grid">
                        @if($event->image_couverture)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $event->image_couverture) }}"
                                 alt="{{ $event->nom }}"
                                 class="gallery-image">
                        </div>
                        @endif
                        @if($event->image_profile)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $event->image_profile) }}"
                                 alt="{{ $event->nom }}"
                                 class="gallery-image">
                        </div>
                        @endif
                        <!-- Placeholder pour plus d'images -->
                        <div class="gallery-placeholder">
                            <i class="fas fa-plus"></i>
                            <span>Plus de photos bientôt</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<!-- Color Thief JS pour extraire la couleur dominante du logo -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.2/color-thief.umd.js"></script>
<!-- Leaflet JS & CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Affiche la carte avec le lieu de l'événement et permet d'ouvrir Google Maps Directions depuis la position de l'utilisateur
document.addEventListener("DOMContentLoaded", function () {
    const mapContainer = document.getElementById('mapContainer');
    const eventLieu = "{{ $event->ville }}, {{ $event->pays }}";
    function geocodeLieu(lieu, callback) {
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(lieu)}`)
            .then(res => res.json())
            .then(data => {
                if(data && data.length > 0) {
                    callback([parseFloat(data[0].lat), parseFloat(data[0].lon)]);
                }
            });
    }
    if(mapContainer) {
        geocodeLieu(eventLieu, function(destCoords) {
            const map = L.map('mapContainer').setView(destCoords, 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);
            const marker = L.marker(destCoords, {icon: L.icon({iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png', iconSize: [32,32], iconAnchor: [16,32]})}).addTo(map);
            marker.bindPopup('Lieu de l\'événement').openPopup();
            marker.on('click', function() {
                if(navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;
                        const destLat = destCoords[0];
                        const destLng = destCoords[1];
                        const routeUrl = `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${destLat},${destLng}`;
                        window.open(routeUrl, '_blank');
                    }, function(error) {
                        alert('Impossible d\'obtenir votre position. Activez la géolocalisation sur votre appareil.');
                    });
                } else {
                    alert('La géolocalisation n\'est pas supportée par votre navigateur.');
                }
            });
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const logoImg = document.querySelector('.event-logo');
    if(logoImg) {
        logoImg.crossOrigin = "anonymous";
        logoImg.addEventListener('load', function() {
            try {
                const colorThief = new ColorThief();
                const color = colorThief.getColor(logoImg);
                const rgb = `rgb(${color[0]},${color[1]},${color[2]})`;
                // Change les variables CSS du thème
                document.documentElement.style.setProperty('--primary-color', rgb);
                document.documentElement.style.setProperty('--primary-light', rgb);
                document.documentElement.style.setProperty('--primary-dark', rgb);
                // Optionnel : changer aussi la couleur des icônes principaux
                const mainIcons = document.querySelectorAll('.detail-icon i, .btn-register i, .btn-action-primary i');
                mainIcons.forEach(icon => {
                    icon.style.color = rgb;
                });
            } catch(e) {
                // fallback couleur primaire
            }
        });
    }
});
</script>
@endsection

<style>
/* Variables CSS */
:root {
    --primary-color: #d90429; /* Rouge vif */
    --primary-light: #ef233c; /* Rouge clair */
    --primary-dark: #000000;  /* Noir */
    --secondary-color: #64748b;
    --success-color: #10b981;
    --warning-color: #f59e0b;
    --danger-color: #ef4444;
    --white: #ffffff;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-800: #1f2937;
    --gray-900: #111827;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}

/* Hero Section avec Image de Couverture */
.event-hero-banner {
    position: relative;
    height: 500px;
    overflow: hidden;
    margin-bottom: 2rem;
}

.hero-image-container {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

.hero-cover-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.event-hero-banner:hover .hero-cover-image {
    transform: scale(1.05);
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
 
    z-index: 1;
}

.hero-content-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 2;
    padding: 2rem 0;
}

/* Carte d'informations avec glassmorphism */
.event-info-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 2rem;
    box-shadow: var(--shadow-xl);
    transition: all 0.3s ease;
}

.event-info-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
}

/* Logo de l'événement */
.event-logo-wrapper {
    position: relative;
}

.event-logo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--white);
    box-shadow: var(--shadow-lg);
}

/* Détails de l'événement */
.event-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 1rem;
    line-height: 1.2;
}

.event-meta {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-600);
    font-size: 0.95rem;
}

.meta-item i {
    color: var(--primary-color);
    font-size: 1.1rem;
}

.event-type {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: var(--white);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

/* Actions de l'événement */
.btn-register {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: var(--white);
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    border: none;
    box-shadow: var(--shadow);
}

.btn-register:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    color: var(--white);
    text-decoration: none;
}

.stat-badge {
    background: var(--gray-100);
    color: var(--gray-700);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    margin-top: 0.5rem;
    display: inline-block;
}

/* Navigation Tabs */
.event-navigation {
    background: var(--white);
    border-bottom: 1px solid var(--gray-200);
    margin-bottom: 2rem;
    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-tabs-wrapper {
    padding: 1rem 0;
}

.event-tabs {
    border: none;
    justify-content: center;
}

.event-tabs .nav-item {
    margin: 0 0.5rem;
}

.event-tabs .nav-link {
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    color: var(--gray-600);
    background: transparent;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.event-tabs .nav-link:hover {
    color: var(--primary-color);
    background: rgba(37, 99, 235, 0.1);
    transform: translateY(-1px);
}

.event-tabs .nav-link.active {
    background: var(--primary-color);
    color: var(--white);
    box-shadow: var(--shadow-md);
}

.event-tabs .nav-link.active:hover {
    background: var(--primary-dark);
    color: var(--white);
}

/* Contenu principal */
.event-content {
    padding: 2rem 0;
}

.tab-content {
    min-height: 400px;
}

.tab-pane {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s ease;
}

.tab-pane.show.active {
    opacity: 1;
    transform: translateY(0);
}

/* Sections */
.section-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 1.5rem;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -0.5rem;
    left: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
    border-radius: 2px;
}

/* Statistiques */
.stats-section {
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color), var(--primary-light));
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.stat-card:hover::before {
    transform: scaleX(1);
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-color);
}

.stat-icon {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    display: block;
    line-height: 1;
}

.stat-label {
    color: var(--gray-500);
    font-size: 0.85rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Description */
.description-section {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
}

.description-content p {
    color: var(--gray-700);
    line-height: 1.6;
    margin: 0;
}

/* Détails */
.details-section {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 2rem;
}

.details-grid {
    display: grid;
    gap: 1.5rem;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--gray-50);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.detail-item:hover {
    background: rgba(37, 99, 235, 0.05);
    transform: translateX(4px);
}

.detail-icon {
    width: 40px;
    height: 40px;
    background: var(--primary-color);
    color: var(--white);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.detail-content {
    flex: 1;
}

.detail-label {
    display: block;
    font-size: 0.85rem;
    color: var(--gray-500);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    display: block;
    font-size: 1rem;
    color: var(--gray-900);
    font-weight: 600;
    margin-top: 0.25rem;
}

.detail-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.detail-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

/* Sidebar */
.event-sidebar {
    position: sticky;
    top: 120px;
}

.sidebar-section {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.sidebar-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 1rem;
}

.sidebar-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.btn-action-primary,
.btn-action-secondary {
    padding: 0.75rem 1rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    text-align: center;
    justify-content: center;
}

.btn-action-primary {
    background: var(--primary-color);
    color: var(--white);
    border: 2px solid var(--primary-color);
}

.btn-action-primary:hover {
    background: var(--primary-dark);
    border-color: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    color: var(--white);
    text-decoration: none;
}

.btn-action-secondary {
    background: transparent;
    color: var(--gray-600);
    border: 2px solid var(--gray-300);
}

.btn-action-secondary:hover {
    background: var(--gray-600);
    color: var(--white);
    border-color: var(--gray-600);
    transform: translateY(-2px);
    text-decoration: none;
}

.sidebar-info {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.info-label {
    font-size: 0.85rem;
    color: var(--gray-500);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-value {
    font-size: 0.95rem;
    color: var(--gray-900);
    font-weight: 600;
}

/* Épreuves */
.epreuves-section {
    padding: 2rem 0;
}

.epreuve-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.epreuve-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, var(--primary-color), var(--primary-light));
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.epreuve-card:hover::before {
    transform: scaleY(1);
}

.epreuve-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-color);
}

.epreuve-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.epreuve-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-900);
    margin: 0;
}

.epreuve-price {
    background: linear-gradient(135deg, var(--success-color), #34d399);
    color: var(--white);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

.epreuve-description {
    color: var(--gray-600);
    line-height: 1.5;
    margin-bottom: 1rem;
}

.epreuve-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.epreuve-meta .meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray-500);
    font-size: 0.9rem;
}

.epreuve-meta .meta-item i {
    color: var(--primary-color);
}

.btn-epreuve {
    background: var(--primary-color);
    color: var(--white);
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    width: 100%;
    justify-content: center;
}

.btn-epreuve:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    color: var(--white);
    text-decoration: none;
}

/* Sponsors */
.sponsors-section {
    padding: 2rem 0;
}

.sponsor-card {
    background: var(--white);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.sponsor-card::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
    transition: all 0.4s ease;
    transform: translate(-50%, -50%);
    border-radius: 50%;
}

.sponsor-card:hover::after {
    width: 200px;
    height: 200px;
}

.sponsor-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-color);
}

.sponsor-logo {
    margin-bottom: 1rem;
}

.sponsor-image {
    max-width: 120px;
    max-height: 80px;
    object-fit: contain;
    border-radius: 8px;
}

.sponsor-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.sponsor-description {
    color: var(--gray-600);
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.sponsor-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: color 0.3s ease;
}

.sponsor-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

/* Galerie */
.gallery-section {
    padding: 2rem 0;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.gallery-item {
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    aspect-ratio: 16/9;
}

.gallery-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.gallery-item:hover .gallery-image {
    transform: scale(1.1);
}

.gallery-placeholder {
    background: var(--gray-100);
    border: 2px dashed var(--gray-300);
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: var(--gray-500);
    font-weight: 500;
    transition: all 0.3s ease;
    aspect-ratio: 16/9;
}

.gallery-placeholder:hover {
    border-color: var(--primary-color);
    background: rgba(37, 99, 235, 0.05);
    color: var(--primary-color);
}

.gallery-placeholder i {
    font-size: 2rem;
}

/* État vide */
.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--gray-500);
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: var(--gray-400);
}

.empty-state h4 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-600);
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: var(--gray-500);
    margin: 0;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .event-hero-banner {
        height: 400px;
    }

    .event-title {
        font-size: 1.75rem;
    }

    .event-info-card {
        padding: 1.5rem;
    }
}

@media (max-width: 768px) {
    .event-hero-banner {
        height: 300px;
    }

    .hero-content-overlay {
        padding: 1rem 0;
    }

    .event-info-card {
        padding: 1rem;
        margin: 0 1rem;
    }

    .event-title {
        font-size: 1.5rem;
    }

    .event-meta {
        gap: 0.25rem;
    }

    .meta-item {
        font-size: 0.85rem;
    }

    .event-navigation {
        position: static;
    }

    .event-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
        justify-content: flex-start;
        padding-bottom: 0.5rem;
    }

    .event-tabs .nav-item {
        flex-shrink: 0;
    }

    .event-tabs .nav-link {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
        white-space: nowrap;
    }

    .event-content {
        padding: 1rem 0;
    }

    .stats-section .row {
        gap: 1rem;
    }

    .stat-card {
        padding: 1rem;
    }

    .stat-number {
        font-size: 1.5rem;
    }

    .description-section,
    .details-section,
    .sidebar-section {
        padding: 1.5rem;
    }

    .details-grid {
        gap: 1rem;
    }

    .detail-item {
        padding: 0.75rem;
    }

    .event-sidebar {
        position: static;
        margin-top: 2rem;
    }

    .gallery-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
}

@media (max-width: 480px) {
    .event-hero-banner {
        height: 250px;
    }

    .event-info-card {
        margin: 0 0.5rem;
        padding: 0.75rem;
    }

    .event-title {
        font-size: 1.25rem;
    }

    .btn-register {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }

    .event-tabs .nav-link {
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
    }

    .section-title {
        font-size: 1.25rem;
    }

    .stat-card {
        padding: 0.75rem;
    }

    .stat-number {
        font-size: 1.25rem;
    }

    .gallery-grid {
        grid-template-columns: 1fr;
    }
}

/* Animations */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInScale {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.animate-slide-up {
    animation: slideInUp 0.6s ease-out;
}

.animate-fade-scale {
    animation: fadeInScale 0.5s ease-out;
}

/* Scrollbar personnalisée */
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

::-webkit-scrollbar-track {
    background: var(--gray-100);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
}
</style>
