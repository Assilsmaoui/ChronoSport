@extends('template')
@section('contenu')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<style>
    .how-other-disclosure {
        display: none;
        margin: 5px 0 0 5px;
    }

    #how-other:checked ~ .how-other-disclosure {
        display: block;
    }

    .event-image-placeholder {
        width: 50px;
        height: 50px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.1);
    }

    .filter-section {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
</style>

<div class="container-xxl py-5 px-0 wow fadeInUp" data-wow-delay="0.1s">
    <!-- Section Événements à venir -->
    <section class="container my-5">
        <h2 class="text-center fw-bold">Évènements à venir</h2>

        <!-- Filtres -->
        <div class="row mt-4 filter-section">
            <div class="col-md-3">
                <h5>ANNÉES</h5>
                <div class="btn-group" role="group" aria-label="Année" id="year-buttons"></div>
            </div>
            <div class="col-md-3">
                <h5>MOIS</h5>
                <select class="form-select filter-month">
                    <option value="">Récents</option>
                    <option value="janvier">Janvier</option>
                    <option value="février">Février</option>
                    <option value="mars">Mars</option>
                    <option value="avril">Avril</option>
                    <option value="mai">Mai</option>
                    <option value="juin">Juin</option>
                    <option value="juillet">Juillet</option>
                    <option value="août">Août</option>
                    <option value="septembre">Septembre</option>
                    <option value="octobre">Octobre</option>
                    <option value="novembre">Novembre</option>
                    <option value="décembre">Décembre</option>
                </select>
            </div>
            <div class="col-md-3">
                <h5>TYPE D'ÉVÉNEMENT</h5>
                <select class="form-select filter-sport">
                    <option value="">(Tous les types)</option>
                    @php
                        $types = $evenements->pluck('type')->filter()->unique()->sort();
                    @endphp
                    @foreach($types as $type)
                        <option value="{{ strtolower($type) }}">{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <h5>RECHERCHE</h5>
                <input type="text" class="form-control filter-search" placeholder="Nom / lieu de l'événement">
            </div>
        </div>

        <!-- Tableau des événements -->
        <table class="table table-hover mt-4 rounded shadow-lg">
            <thead class="bg-primary text-white">
                <tr>
                    <th>ÉVÉNEMENT</th>
                    <th>Organisateur</th>
                    <th>Emplacement</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody id="eventsTable">
                @forelse ($evenements as $event)
                    <tr
                        data-year="{{ \Carbon\Carbon::parse($event->date)->format('Y') }}"
                        data-month="{{ \Carbon\Carbon::parse($event->date)->format('F') }}"
                        data-sport="{{ $event->type ?? '' }}"
                        data-href="#"
                    >
                        <td>
                            @if($event->image_couverture)
                                <img src="{{ asset('storage/' . $event->image_couverture) }}"
                                     width="50"
                                     height="50"
                                     class="img-thumbnail"
                                     alt="{{ $event->nom }}"
                                     style="object-fit: cover;">
                            @else
                                <div class="event-image-placeholder">
                                    <i class="fas fa-calendar-alt text-muted"></i>
                                </div>
                            @endif
                            🏃 {{ $event->nom }}
                        </td>
                        <td>
                            @if($event->organisateur)
                                {{ $event->organisateur->nom }} {{ $event->organisateur->prenom }}
                            @else
                                Non spécifié
                            @endif
                        </td>
                        <td>{{ $event->ville ?? 'Non spécifié' }}</td>
                        <td>{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                <h5>Aucun événement trouvé</h5>
                                <p>Il n'y a actuellement aucun événement programmé.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const currentYear = new Date().getFullYear();
        const yearButtonsContainer = document.getElementById("year-buttons");
        const monthFilter = document.querySelector(".filter-month");
        const sportFilter = document.querySelector(".filter-sport");
        const searchFilter = document.querySelector(".filter-search");
        const eventRows = document.querySelectorAll("#eventsTable tr");

        let activeYear = currentYear;

        function generateYearButtons(centerYear) {
            yearButtonsContainer.innerHTML = "";
            const yearsToShow = [centerYear - 1, centerYear, centerYear + 1];
            yearsToShow.forEach(year => {
                const button = document.createElement("button");
                button.classList.add("btn", "btn-dark", "filter-year", "mx-1");
                button.setAttribute("data-year", year);
                button.textContent = year;
                if (year === centerYear) button.classList.add("active");
                button.addEventListener("click", function () {
                    activeYear = parseInt(this.dataset.year);
                    generateYearButtons(activeYear);
                    filterEvents();
                });
                yearButtonsContainer.appendChild(button);
            });
        }

        function filterEvents() {
            const selectedMonth = monthFilter.value.toLowerCase();
            const selectedSport = sportFilter.value.toLowerCase();
            const searchText = searchFilter.value.trim().toLowerCase();

            // Mapping des mois anglais vers français
            const monthMapping = {
                'january': 'janvier',
                'february': 'février',
                'march': 'mars',
                'april': 'avril',
                'may': 'mai',
                'june': 'juin',
                'july': 'juillet',
                'august': 'août',
                'september': 'septembre',
                'october': 'octobre',
                'november': 'novembre',
                'december': 'décembre'
            };

            eventRows.forEach(row => {
                const eventYear = parseInt(row.dataset.year);
                const eventMonthEn = row.dataset.month.toLowerCase();
                const eventMonthFr = monthMapping[eventMonthEn] || eventMonthEn;
                const eventSport = row.dataset.sport.toLowerCase();
                const eventText = row.innerText.toLowerCase();

                let showRow = false;

                if (searchText !== "") {
                    const matchSearch = eventText.includes(searchText);
                    const matchMonth = !selectedMonth || eventMonthFr === selectedMonth;
                    const matchSport = !selectedSport || eventSport === selectedSport;
                    showRow = matchSearch && matchMonth && matchSport;
                } else {
                    const matchYear = eventYear === activeYear;
                    const matchMonth = !selectedMonth || eventMonthFr === selectedMonth;
                    const matchSport = !selectedSport || eventSport === selectedSport;
                    showRow = matchYear && matchMonth && matchSport;
                }

                row.style.display = showRow ? "" : "none";
            });
        }

        generateYearButtons(currentYear);
        activeYear = currentYear;
        filterEvents();

        monthFilter.addEventListener("change", filterEvents);
        sportFilter.addEventListener("change", filterEvents);
        searchFilter.addEventListener("input", filterEvents);
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Remove click functionality since this is a public calendar view
        // Users can view event details but not navigate to admin pages
        document.querySelectorAll("#eventsTable tr").forEach(row => {
            row.style.cursor = "default"; // Change cursor to default
        });
    });
</script>
@endsection
