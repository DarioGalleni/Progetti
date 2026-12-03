<x-famiglia-layout :title="'Oggi - ' . $bambino->nome . ' ' . $bambino->cognome" :bambino="$bambino">
    <!-- Intestazione Giornata -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 fw-bold mb-0">Giornata di Oggi</h1>
            <p class="text-muted small mb-0">{{ $oggi->translatedFormat('l d/m/Y') }}</p>
        </div>
        <a href="{{ route('famiglia.storico') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-calendar-range me-1"></i> Storico
        </a>
    </div>

    @if ($isOggiChiuso)
        <div class="alert alert-secondary small d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-door-closed flex-shrink-0"></i>
            <div>
                <strong>Asilo chiuso oggi:</strong> {{ $motivoChiusuraOggi ?? 'Chiusura programmata' }}.
            </div>
        </div>
    @endif

    <div class="row g-3">
        <!-- 1. Presenza Odierna -->
        <div class="col-12">
            <div class="card border shadow-sm">
                <div class="card-body p-3 d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="small text-uppercase text-muted fw-semibold">Presenza</div>
                        <div class="fw-semibold mt-1">
                            @if ($presenzaOggi?->stato === 'presente')
                                Presente al nido
                            @elseif ($presenzaOggi?->stato === 'assente')
                                Assente
                            @elseif ($isOggiChiuso)
                                Struttura chiusa
                            @else
                                In attesa di registrazione
                            @endif
                        </div>
                    </div>

                    @if ($presenzaOggi?->stato === 'presente')
                        <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1 py-2 px-3">
                            <span class="nido-dot nido-dot-green"></span> Presente
                        </span>
                    @elseif ($presenzaOggi?->stato === 'assente')
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1 py-2 px-3">
                            <span class="nido-dot nido-dot-red"></span> Assente
                        </span>
                    @elseif ($isOggiChiuso)
                        <span class="badge bg-secondary-subtle text-dark border d-inline-flex align-items-center gap-1 py-2 px-3">
                            <span class="nido-dot nido-dot-black"></span> Chiuso
                        </span>
                    @else
                        <span class="badge bg-light text-secondary border d-inline-flex align-items-center gap-1 py-2 px-3">
                            <span class="nido-dot nido-dot-empty"></span> Non registrato
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- 2. Pasto Odierno -->
        <div class="col-12 col-md-6">
            <div class="card border shadow-sm h-100 overflow-hidden">
                <img
                    src="{{ asset('images/nido-pasti.jpg') }}"
                    alt="Pasto del giorno"
                    class="card-img-top object-fit-cover"
                    style="height: 120px;"
                >
                <div class="card-header bg-nido-sage py-2 px-3 d-flex justify-content-between align-items-center">
                    <span class="small fw-bold text-uppercase">Pasto di Oggi</span>
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="card-body p-3">
                    @if ($pastoOggi)
                        <div class="mb-2">
                            <div class="small text-muted">Piatto</div>
                            <div class="fw-semibold">{{ $pastoOggi->piatto }}</div>
                        </div>
                        <div class="mb-2">
                            <div class="small text-muted">Frutta</div>
                            <div class="fw-semibold">{{ $pastoOggi->frutta }}</div>
                        </div>
                        @if ($pastoOggi->note)
                            <div class="pt-2 border-top small text-muted">
                                <strong>Note:</strong> {{ $pastoOggi->note }}
                            </div>
                        @endif
                    @else
                        <p class="text-muted small mb-0">Nessun pasto ancora registrato per la giornata odierna.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- 3. Sonno Odierno -->
        <div class="col-12 col-md-6">
            <div class="card border shadow-sm h-100 overflow-hidden">
                <img
                    src="{{ asset('images/nido-riposo.jpg') }}"
                    alt="Riposo del giorno"
                    class="card-img-top object-fit-cover"
                    style="height: 120px;"
                >
                <div class="card-header bg-nido-sage py-2 px-3 d-flex justify-content-between align-items-center">
                    <span class="small fw-bold text-uppercase">Riposo di Oggi</span>
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="card-body p-3">
                    @if ($sonnoOggi)
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <div class="small text-muted">Mattina</div>
                                <div class="fw-semibold">{{ $sonnoOggi->ore_mattina ?? '—' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Pomeriggio</div>
                                <div class="fw-semibold">{{ $sonnoOggi->ore_pomeriggio ?? '—' }}</div>
                            </div>
                        </div>
                        @if ($sonnoOggi->note)
                            <div class="pt-2 border-top small text-muted">
                                <strong>Note:</strong> {{ $sonnoOggi->note }}
                            </div>
                        @endif
                    @else
                        <p class="text-muted small mb-0">Nessun dato sul riposo ancora registrato per oggi.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- 4. Ultima Ricevuta Disponibile -->
        @if ($ultimaRicevutaDisponibile)
            <div class="col-12">
                <div class="card border shadow-sm">
                    <div class="card-body p-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                        <div>
                            <div class="small text-uppercase text-nido-terracotta fw-semibold">Ricevuta Retta Disponibile</div>
                            <div class="fw-semibold mt-1">
                                {{ $ultimaRicevutaDisponibile->titolo_mese }} &mdash; &euro; {{ number_format((float) $ultimaRicevutaDisponibile->importo, 2, ',', '.') }}
                            </div>
                        </div>
                        <div class="d-grid gap-2 d-sm-flex">
                            <a href="{{ route('famiglia.ricevute.show', $ultimaRicevutaDisponibile) }}" class="btn btn-sm btn-primary py-2 py-sm-1 px-3">
                                <i class="bi bi-printer me-1"></i> Apri Ricevuta
                            </a>
                            <a href="{{ route('famiglia.ricevute') }}" class="btn btn-sm btn-outline-secondary py-2 py-sm-1 px-3">
                                Tutte le Ricevute
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-famiglia-layout>
