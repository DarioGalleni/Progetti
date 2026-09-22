<x-layout :title="$film->titolo">

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background:transparent;">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-primary text-decoration-none">Home</a>
            </li>
            <li class="breadcrumb-item active text-white-50">{{ $film->titolo }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        {{-- Locandina --}}
        <div class="col-md-4 col-lg-3">
            @if($film->locandina_url)
                <img src="{{ $film->locandina_url }}" alt="{{ $film->titolo }}"
                    class="img-fluid rounded-3 shadow-lg w-100"
                    style="max-height:500px;object-fit:cover;">
            @else
                <div class="d-flex align-items-center justify-content-center rounded-3"
                    style="height:400px;background:#1c1c1c;font-size:5rem;color:#2a2a2a;">
                    <i class="bi bi-camera-reels"></i>
                </div>
            @endif
        </div>

        {{-- Info Film --}}
        <div class="col-md-8 col-lg-9">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="film-genre-badge">{{ $film->genere }}</span>
                @if($film->voto)
                    <span class="badge bg-warning text-dark fw-bold">
                        <i class="bi bi-star-fill me-1"></i>{{ number_format($film->voto, 1) }}/10
                    </span>
                @endif
            </div>

            <h1 class="fw-bold text-white mb-1" style="font-size:2.5rem;">{{ $film->titolo }}</h1>

            <div class="d-flex flex-wrap gap-3 mb-4 text-white-50 small">
                <span>
                    <i class="bi bi-camera-reels me-1"></i>Regia:
                    <strong class="text-white">{{ $film->regista }}</strong>
                </span>
                <span>
                    <i class="bi bi-clock me-1"></i>
                    <strong class="text-white">{{ $film->durata_formattata }}</strong>
                </span>
                @if($film->anno)
                <span>
                    <i class="bi bi-calendar me-1"></i>
                    <strong class="text-white">{{ $film->anno }}</strong>
                </span>
                @endif
            </div>

            <p class="text-white-50 mb-4" style="font-size:1.05rem;line-height:1.7;">
                {{ $film->descrizione }}
            </p>

            {{-- Proiezioni --}}
            <h4 class="fw-bold text-white mb-3">
                <i class="bi bi-calendar3 me-2 text-primary"></i>Prossime proiezioni
            </h4>

            @if($screenings->isEmpty())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Nessuna proiezione programmata per questo film.
                </div>
            @else
                <div class="row g-3">
                    @foreach($screenings as $screening)
                    <div class="col-sm-6 col-lg-4">
                        <a href="{{ route('screenings.show', $screening) }}" class="screening-item text-decoration-none">
                            <div class="time-badge">{{ $screening->data_ora->format('H:i') }}</div>
                            <div class="text-white-50 small">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $screening->data_ora->translatedFormat('l d M Y') }}
                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <small class="text-white-50">
                                    <i class="bi bi-door-open me-1"></i>{{ $screening->sala }}
                                </small>
                                <span class="badge {{ $screening->posti_disponibili > 10 ? 'bg-success' : ($screening->posti_disponibili > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                    {{ $screening->posti_disponibili }} posti
                                </span>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

</x-layout>
