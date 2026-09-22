<nav class="navbar navbar-expand-lg navbar-cinema sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-camera-reels-fill me-1"></i>Cinema<span>Ticket</span>
        </a>
        <button class="navbar-toggler border-0" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Apri menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto ms-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-gear me-1"></i>Admin
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end"
                        style="background:#1c1c1c;border-color:#2a2a2a;"
                        aria-labelledby="adminDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.films.index') }}">
                                <i class="bi bi-film me-2"></i>Gestione Film
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.screenings.index') }}">
                                <i class="bi bi-calendar3 me-2"></i>Proiezioni
                            </a>
                        </li>
                        <li><hr class="dropdown-divider" style="border-color:#2a2a2a;"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.films.create') }}">
                                <i class="bi bi-plus-circle me-2"></i>Aggiungi Film
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.screenings.create') }}">
                                <i class="bi bi-plus-circle me-2"></i>Nuova Proiezione
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
