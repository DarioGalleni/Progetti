<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Piccolo Mondo - Gestionale Asilo Nido' }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navbar />

    <main class="container py-3 py-md-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3 mb-md-4" role="alert">
                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                <div class="fw-semibold small">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3 mb-md-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <div class="fw-semibold small">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="bg-white border-top py-3 mt-auto text-muted small">
        <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-1 text-center text-md-start">
            <span class="fw-semibold text-dark">Asilo Nido &ldquo;Piccolo Mondo&rdquo; &mdash; Gestionale</span>
            <span>Anno Educativo 2026/2027 &bull; {{ now()->format('Y') }}</span>
        </div>
    </footer>
</body>
</html>
