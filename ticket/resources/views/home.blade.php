<x-layout title="Film in Programmazione">

{{-- ── Hero ─────────────────────────────────────────────────────────────────── --}}
<section class="hero-section">
    <div class="container position-relative">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <div class="hero-title mb-3">
                    Il cinema che <span class="accent">ami</span>,<br>
                    a portata di <span class="accent">click</span>.
                </div>
                <p class="hero-subtitle mb-4">
                    Scegli il film, seleziona il tuo posto preferito e prenota il biglietto in pochi secondi.
                </p>
                <a href="#film-section" class="btn btn-primary btn-lg px-5 fw-bold">
                    <i class="bi bi-camera-reels me-2"></i>Vedi i film
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ── Film in Programmazione ──────────────────────────────────────────────── --}}
<section class="py-5" id="film-section">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="section-title mb-0">Film in Programmazione</h2>
            <span class="badge bg-primary rounded-pill px-3 py-2">{{ $films->count() }} film</span>
        </div>

        @if($films->isEmpty())
        <div class="text-center py-5">
            <div style="font-size:4rem;"><i class="bi bi-film"></i></div>
            <h4 class="mt-3 text-white-50">Nessun film in programmazione</h4>
            <a href="{{ route('admin.films.create') }}" class="btn btn-primary mt-3">
                Aggiungi il primo film
            </a>
        </div>
        @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4">
            @foreach($films as $film)
            <div class="col">
                <div class="film-card">
                    @if($film->locandina_url)
                        <img src="{{ $film->locandina_url }}"
                            alt="Locandina {{ $film->titolo }}"
                            class="film-poster" loading="lazy">
                    @else
                        <div class="film-poster-placeholder">
                            <i class="bi bi-camera-reels"></i>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <h3 class="film-title mb-0">{{ $film->titolo }}</h3>
                            @if($film->voto)
                                <span class="badge bg-warning text-dark fw-bold flex-shrink-0">
                                    <i class="bi bi-star-fill me-1"></i>{{ number_format($film->voto, 1) }}
                                </span>
                            @endif
                        </div>

                        <div class="mb-2">
                            <span class="film-genre-badge">{{ $film->genere }}</span>
                        </div>

                        <div class="film-meta mb-3 d-flex gap-3">
                            <span><i class="bi bi-clock me-1"></i>{{ $film->durata_formattata }}</span>
                            @if($film->anno)
                                <span><i class="bi bi-calendar me-1"></i>{{ $film->anno }}</span>
                            @endif
                        </div>

                        <p class="text-white-50 small mb-3 flex-grow-1" style="line-height:1.5;">
                            {{ Str::limit($film->descrizione, 100) }}
                        </p>

                        <a href="{{ route('films.show', $film) }}" class="btn btn-book w-100">
                            <i class="bi bi-ticket-perforated me-2"></i>Prenota un posto
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- ── Come Funziona ───────────────────────────────────────────────────────── --}}
<section class="py-5" style="background:#111;border-top:1px solid #1c1c1c;border-bottom:1px solid #1c1c1c;">
    <div class="container">
        <h2 class="section-title text-center mb-5" style="display:inline-block;width:100%;text-align:center;">
            Come funziona
        </h2>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4">
                    <div style="font-size:3rem;margin-bottom:1rem;color:#e50914;">
                        <i class="bi bi-camera-reels-fill"></i>
                    </div>
                    <h5 class="fw-bold text-white">1. Scegli il film</h5>
                    <p class="text-white-50">Sfoglia i film in programmazione e trova quello che ti ispira.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div style="font-size:3rem;margin-bottom:1rem;color:#e50914;">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                    </div>
                    <h5 class="fw-bold text-white">2. Seleziona il posto</h5>
                    <p class="text-white-50">Visualizza la sala e scegli il tuo posto tra i 100 disponibili.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4">
                    <div style="font-size:3rem;margin-bottom:1rem;color:#e50914;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold text-white">3. Conferma la prenotazione</h5>
                    <p class="text-white-50">Inserisci nome ed email e ricevi il tuo codice di prenotazione.</p>
                </div>
            </div>
        </div>
    </div>
</section>

</x-layout>
