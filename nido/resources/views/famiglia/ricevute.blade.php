<x-famiglia-layout :title="'Ricevute - ' . $bambino->nome . ' ' . $bambino->cognome" :bambino="$bambino">
    <div class="mb-3">
        <h1 class="h4 fw-bold mb-0">Rette e Ricevute</h1>
        <p class="text-muted small mb-0">
            Le ricevute sono consultabili e stampabili non appena rese disponibili dall'amministrazione.
        </p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 g-3">
        @foreach ($mesi as $mese)
            @php
                $pagamento = $mese['pagamento'] ?? null;
            @endphp
            <div class="col">
                <div class="card border shadow-sm h-100">
                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h2 class="h6 fw-bold mb-0">{{ $mese['titolo'] }}</h2>
                                @if ($pagamento && $pagamento->ricevuta_disponibile)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Ricevuta disponibile</span>
                                @elseif ($pagamento)
                                    <span class="badge bg-light text-secondary border">Pagato</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border">In attesa</span>
                                @endif
                            </div>

                            @if ($pagamento)
                                <div class="fs-5 fw-bold font-monospace my-1">
                                    &euro; {{ number_format((float) $pagamento->importo, 2, ',', '.') }}
                                </div>
                                <div class="small text-muted">
                                    Data versamento: <strong class="text-dark">{{ $pagamento->data_pagamento?->format('d/m/Y') ?? '-' }}</strong>
                                </div>
                                <div class="small text-muted">
                                    Metodo: <strong class="text-dark">{{ $pagamento->metodo_pagamento ?? '-' }}</strong>
                                </div>
                            @else
                                <p class="text-muted small mt-2 mb-0">Nessun pagamento registrato per questo mese.</p>
                            @endif
                        </div>

                        <div class="mt-3 pt-2 border-top">
                            @if ($pagamento && $pagamento->ricevuta_disponibile)
                                <div class="d-grid">
                                    <a href="{{ route('famiglia.ricevute.show', $pagamento) }}" class="btn btn-sm btn-primary py-2">
                                        <i class="bi bi-printer me-1"></i> Visualizza / Stampa Ricevuta
                                    </a>
                                </div>
                            @elseif ($pagamento)
                                <div class="small text-muted">
                                    <i class="bi bi-hourglass-split me-1"></i> Ricevuta in attesa di pubblicazione da parte della segreteria.
                                </div>
                            @else
                                <div class="small text-muted">&mdash;</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-famiglia-layout>
