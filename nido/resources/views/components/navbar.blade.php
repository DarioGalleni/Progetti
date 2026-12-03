<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark py-1" href="{{ route('dashboard') }}">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary text-white fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">PM</span>
            <span class="lh-1">
                <span class="d-block fs-6">Piccolo Mondo</span>
                <small class="fw-normal text-muted" style="font-size: 0.7rem;">Asilo Nido &bull; Gestionale</small>
            </span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavOffcanvas" aria-controls="mobileNavOffcanvas" aria-label="Apri menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas-lg offcanvas-end" tabindex="-1" id="mobileNavOffcanvas" aria-labelledby="mobileNavOffcanvasLabel">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title fw-bold" id="mobileNavOffcanvasLabel">Menu Navigazione</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#mobileNavOffcanvas" aria-label="Chiudi"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 w-100 justify-content-lg-end">
                    <li class="nav-item">
                        <a class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('dashboard') ? 'active fw-semibold bg-nido-sage' : 'text-secondary' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-house d-lg-none me-2"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('presenze.*') ? 'active fw-semibold bg-nido-sage' : 'text-secondary' }}" href="{{ route('presenze.index') }}">
                            <i class="bi bi-calendar2-check d-lg-none me-2"></i>Presenze
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('cibo.*') ? 'active fw-semibold bg-nido-sage' : 'text-secondary' }}" href="{{ route('cibo.index') }}">
                            <i class="bi bi-journal-text d-lg-none me-2"></i>Pasti
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('sonno.*') ? 'active fw-semibold bg-nido-sage' : 'text-secondary' }}" href="{{ route('sonno.index') }}">
                            <i class="bi bi-clock-history d-lg-none me-2"></i>Sonno
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('pagamenti.*') ? 'active fw-semibold bg-nido-sage' : 'text-secondary' }}" href="{{ route('pagamenti.index') }}">
                            <i class="bi bi-receipt d-lg-none me-2"></i>Pagamenti
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('bambini.index') ? 'active fw-semibold bg-nido-sage' : 'text-secondary' }}" href="{{ route('bambini.index') }}">
                            <i class="bi bi-people d-lg-none me-2"></i>Bambini
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-2 px-3 py-2 text-nido-terracotta fw-semibold" href="{{ route('famiglia.login') }}">
                            <i class="bi bi-person-lock d-lg-none me-2"></i>Area Famiglie
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-3 mt-lg-0">
                        <a class="btn btn-primary btn-sm w-100 py-2 py-lg-1 px-3" href="{{ route('bambini.create') }}">
                            <i class="bi bi-plus-lg me-1"></i> Nuova Iscrizione
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
