<x-famiglia-layout :title="'Profilo - ' . $bambino->nome . ' ' . $bambino->cognome" :bambino="$bambino">
    <div class="mb-3">
        <h1 class="h4 fw-bold mb-0">Profilo Bambino</h1>
        <p class="text-muted small mb-0">Dati anagrafici e inquadramento tariffario registrati presso la segreteria.</p>
    </div>

    <div class="card border shadow-sm mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row g-3">
                <div class="col-6">
                    <div class="small text-uppercase text-muted fw-semibold">Nome</div>
                    <div class="fw-semibold">{{ $bambino->nome }}</div>
                </div>
                <div class="col-6">
                    <div class="small text-uppercase text-muted fw-semibold">Cognome</div>
                    <div class="fw-semibold">{{ $bambino->cognome }}</div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="small text-uppercase text-muted fw-semibold">Data di Nascita</div>
                    <div class="fw-semibold">{{ $bambino->data_di_nascita->format('d/m/Y') }} ({{ $bambino->eta_dettagliata }})</div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="small text-uppercase text-muted fw-semibold">Codice Fiscale</div>
                    <div class="fw-semibold font-monospace">{{ $bambino->codice_fiscale }}</div>
                </div>
                <div class="col-12">
                    <div class="small text-uppercase text-muted fw-semibold">Frequenza e Retta Mensile</div>
                    <div class="fw-semibold">
                        {{ $bambino->etichettaFrequenza() }} &mdash; &euro; {{ number_format($bambino->rettaMensileStandard(), 2, ',', '.') }}/mese
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border shadow-sm mb-3">
        <div class="card-header bg-body-tertiary py-2 px-3">
            <span class="small fw-bold text-uppercase text-muted">ISEE e Agevolazioni (INPS / Nidi Gratis Toscana)</span>
        </div>
        <div class="card-body p-3">
            <div class="row g-3 small">
                <div class="col-12 col-sm-4">
                    <div class="text-muted">ISEE Minorenni</div>
                    <div class="fw-semibold">
                        {{ $bambino->isee_valore !== null ? '€ ' . number_format((float) $bambino->isee_valore, 2, ',', '.') : 'Non dichiarato' }}
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="text-muted">Bonus INPS ({{ $agevolazioni['categoria_nascita'] }})</div>
                    <div class="fw-semibold">&euro; {{ number_format($agevolazioni['bonus_inps_mensile'], 2, ',', '.') }}/mese</div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="text-muted">Nidi Gratis Regione Toscana</div>
                    <div class="fw-semibold {{ $agevolazioni['nidi_gratis_idoneo'] ? 'text-success' : 'text-muted' }}">
                        {{ $agevolazioni['nidi_gratis_idoneo'] ? 'Idoneo (max € 527,27/mese)' : 'Non applicabile' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-grid d-sm-flex justify-content-sm-end">
        <form action="{{ route('famiglia.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 py-2 py-sm-1 px-4">
                <i class="bi bi-box-arrow-right me-1"></i> Disconnetti
            </button>
        </form>
    </div>
</x-famiglia-layout>
