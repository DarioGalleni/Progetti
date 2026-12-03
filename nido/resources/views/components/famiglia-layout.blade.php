@props(['title' => 'Area Famiglie - Piccolo Mondo', 'bambino' => null])
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100 {{ $bambino ? 'pb-5 pb-md-0' : '' }}">
    @if ($bambino)
        <!-- Top Navbar Famiglia -->
        <nav class="navbar navbar-expand-md bg-white border-bottom sticky-top shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark py-1" href="{{ route('famiglia.home') }}">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary text-white fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">
                        {{ strtoupper(substr($bambino->nome, 0, 1) . substr($bambino->cognome, 0, 1)) }}
                    </span>
                    <span class="lh-1">
                        <span class="d-block fs-6">{{ $bambino->nome }} {{ $bambino->cognome }}</span>
                        <small class="fw-normal text-muted" style="font-size: 0.7rem;">Area Famiglie &bull; Piccolo Mondo</small>
                    </span>
                </a>

                <!-- Menu Desktop -->
                <div class="d-none d-md-flex align-items-center gap-1 ms-auto">
                    <a href="{{ route('famiglia.home') }}" class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('famiglia.home') ? 'fw-semibold bg-nido-sage' : 'text-secondary' }}">
                        Oggi
                    </a>
                    <a href="{{ route('famiglia.storico') }}" class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('famiglia.storico') ? 'fw-semibold bg-nido-sage' : 'text-secondary' }}">
                        Storico
                    </a>
                    <a href="{{ route('famiglia.ricevute') }}" class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('famiglia.ricevute*') ? 'fw-semibold bg-nido-sage' : 'text-secondary' }}">
                        Ricevute
                    </a>
                    <a href="{{ route('famiglia.profilo') }}" class="nav-link rounded-2 px-3 py-2 {{ request()->routeIs('famiglia.profilo') ? 'fw-semibold bg-nido-sage' : 'text-secondary' }}">
                        Profilo
                    </a>
                    <form action="{{ route('famiglia.logout') }}" method="POST" class="ms-2">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-box-arrow-right me-1"></i> Esci
                        </button>
                    </form>
                </div>

                <!-- Logout rapido su mobile in alto a destra -->
                <form action="{{ route('famiglia.logout') }}" method="POST" class="d-md-none">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Esci">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </nav>
    @endif

    <main class="container py-3 py-md-4 flex-grow-1" style="max-width: 860px;">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3 small" role="alert">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <div class="fw-semibold">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 mb-3 small" role="alert">
                <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                <div class="fw-semibold">{{ session('info') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3 small" role="alert">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <div class="fw-semibold">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
            </div>
        @endif

        {{ $slot }}
    </main>

    @if ($bambino)
        <!-- Bottom Navigation Bar Mobile-First (visibile solo su smartphone/tablet < md) -->
        <nav class="navbar fixed-bottom bg-white border-top d-md-none py-1 shadow-sm" aria-label="Menu principale famiglia">
            <div class="container-fluid px-1">
                <div class="row row-cols-4 g-0 w-100 text-center">
                    <div class="col">
                        <a href="{{ route('famiglia.home') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->routeIs('famiglia.home') ? 'text-primary fw-bold' : 'text-muted' }}">
                            <i class="bi {{ request()->routeIs('famiglia.home') ? 'bi-house-fill' : 'bi-house' }} fs-5"></i>
                            <span style="font-size: 0.72rem;">Oggi</span>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('famiglia.storico') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->routeIs('famiglia.storico') ? 'text-primary fw-bold' : 'text-muted' }}">
                            <i class="bi {{ request()->routeIs('famiglia.storico') ? 'bi-calendar-range-fill' : 'bi-calendar-range' }} fs-5"></i>
                            <span style="font-size: 0.72rem;">Storico</span>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('famiglia.ricevute') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->routeIs('famiglia.ricevute*') ? 'text-primary fw-bold' : 'text-muted' }}">
                            <i class="bi {{ request()->routeIs('famiglia.ricevute*') ? 'bi-receipt-cutoff' : 'bi-receipt' }} fs-5"></i>
                            <span style="font-size: 0.72rem;">Ricevute</span>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('famiglia.profilo') }}" class="d-flex flex-column align-items-center text-decoration-none py-1 {{ request()->routeIs('famiglia.profilo') ? 'text-primary fw-bold' : 'text-muted' }}">
                            <i class="bi {{ request()->routeIs('famiglia.profilo') ? 'bi-person-fill' : 'bi-person' }} fs-5"></i>
                            <span style="font-size: 0.72rem;">Profilo</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    @endif
</body>
</html>
