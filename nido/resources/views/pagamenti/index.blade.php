<x-layout title="Gestione Pagamenti e Rette - Asilo Nido">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3 mb-md-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Registro Pagamenti Rette</h1>
            <p class="text-muted small mb-0">
                Mese attivo: <strong>{{ $dettaglioMese['titolo'] ?? '' }}</strong> &bull;
                Incassato: <strong class="text-dark">&euro; {{ number_format($totaleIncassatoMese, 2, ',', '.') }}</strong>
            </p>
        </div>
        <div class="small text-muted">
            Modificabile fino al <strong>{{ $fineMeseRiferimento->format('d/m/Y 23:59') }}</strong>
        </div>
    </div>

    <!-- Selettore Mese (scroll orizzontale su mobile, wrap su desktop) -->
    <div class="card border shadow-sm mb-3 mb-md-4">
        <div class="card-body p-3">
            <div class="d-flex flex-nowrap flex-md-wrap gap-2 overflow-auto pb-1 pb-md-0">
                @foreach ($mesiBase as $itemMese)
                    <a
                        href="{{ route('pagamenti.index', ['mese' => $itemMese['chiave']]) }}"
                        class="btn btn-sm text-nowrap {{ $meseSelezionato === $itemMese['chiave'] ? 'btn-primary' : 'btn-outline-secondary' }}"
                    >
                        {{ $itemMese['titolo'] }}
                    </a>
                @endforeach
            </div>

            @if (! $isMeseModificabile)
                <div class="alert alert-secondary small py-2 px-3 mt-3 mb-0">
                    <i class="bi bi-lock-fill me-1"></i> Termine mensile concluso: i pagamenti di {{ $dettaglioMese['titolo'] ?? $meseSelezionato }} sono bloccati.
                </div>
            @endif
        </div>
    </div>

    <!-- Elenco Bambini -->
    <div class="card border shadow-sm">
        <div class="card-header bg-body-tertiary py-3 d-flex align-items-center justify-content-between">
            <h2 class="h6 fw-bold mb-0">Stato Pagamenti &mdash; {{ $dettaglioMese['titolo'] ?? '' }}</h2>
            <span class="small text-muted">Iscritti: <strong>{{ $bambini->count() }}</strong></span>
        </div>

        <div class="card-body p-3 p-md-4">
            @if ($bambini->isEmpty())
                <div class="text-center py-4 text-muted small">Nessun bambino iscritto in archivio.</div>
            @else
                <div class="row g-3">
                    @foreach ($bambini as $bambino)
                        @php
                            $pagamento = $pagamentiPerBambino[$bambino->id] ?? null;
                            $giaPagato = $pagamento !== null;
                        @endphp
                        <div class="col-12 col-xl-6">
                            <div class="card border {{ $giaPagato ? 'border-success-subtle' : '' }} h-100">
                                <div class="card-body p-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-nido-sage fw-bold flex-shrink-0" style="width: 38px; height: 38px; font-size: 0.85rem;">
                                                    {{ strtoupper(substr($bambino->nome, 0, 1) . substr($bambino->cognome, 0, 1)) }}
                                                </span>
                                                <div>
                                                    <a href="{{ route('bambini.show', $bambino) }}" class="fw-semibold text-decoration-none text-dark d-block">
                                                        {{ $bambino->nome }} {{ $bambino->cognome }}
                                                    </a>
                                                    <span class="text-muted small">{{ $bambino->etichettaFrequenza() }}</span>
                                                </div>
                                            </div>

                                            @if ($giaPagato)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">
                                                    Pagato &euro; {{ number_format((float) $pagamento->importo, 2, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border">In attesa</span>
                                            @endif
                                        </div>

                                        @if ($giaPagato)
                                            <div class="bg-body-tertiary border rounded-2 py-2 px-3 mb-3 small">
                                                <div class="d-flex justify-content-between flex-wrap gap-1">
                                                    <span><strong>Versamento:</strong> {{ $pagamento->data_pagamento->format('d/m/Y') }}</span>
                                                    <span><strong>Metodo:</strong> {{ $pagamento->metodo_pagamento ?? 'Bonifico' }}</span>
                                                </div>
                                                @if ($pagamento->note)
                                                    <div class="text-muted mt-1">Note: {{ $pagamento->note }}</div>
                                                @endif
                                            </div>
                                        @endif

                                        <form action="{{ route('pagamenti.store-or-update', $bambino) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="mese_riferimento" value="{{ $meseSelezionato }}">
                                            <input type="hidden" name="titolo_mese" value="{{ $dettaglioMese['titolo'] ?? $meseSelezionato }}">

                                            <div class="row g-2 mb-3">
                                                <div class="col-12 col-sm-6">
                                                    <label class="form-label fw-semibold small mb-1">Importo Pagato (&euro;)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">&euro;</span>
                                                        <input
                                                            type="number"
                                                            step="0.01"
                                                            min="0"
                                                            name="importo"
                                                            value="{{ old('importo', $pagamento?->importo ?? number_format($bambino->rettaMensileStandard(), 2, '.', '')) }}"
                                                            class="form-control"
                                                            placeholder="Es. {{ number_format($bambino->rettaMensileStandard(), 2, '.', '') }}"
                                                            required
                                                        >
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <label class="form-label fw-semibold small mb-1">Data Pagamento</label>
                                                    <input
                                                        type="date"
                                                        name="data_pagamento"
                                                        value="{{ old('data_pagamento', $pagamento?->data_pagamento?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                                                        class="form-control"
                                                        required
                                                    >
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <label class="form-label fw-semibold small mb-1">Metodo</label>
                                                    <select name="metodo_pagamento" class="form-select">
                                                        @php $metodo = $pagamento?->metodo_pagamento ?? 'Bonifico Bancario'; @endphp
                                                        <option value="Bonifico Bancario" {{ $metodo === 'Bonifico Bancario' ? 'selected' : '' }}>Bonifico Bancario</option>
                                                        <option value="Contanti" {{ $metodo === 'Contanti' ? 'selected' : '' }}>Contanti</option>
                                                        <option value="POS / Carta" {{ $metodo === 'POS / Carta' ? 'selected' : '' }}>POS / Carta</option>
                                                        <option value="RID / Addebito Diretto" {{ $metodo === 'RID / Addebito Diretto' ? 'selected' : '' }}>RID / Addebito Diretto</option>
                                                    </select>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <label class="form-label fw-semibold small mb-1">Note</label>
                                                    <input
                                                        type="text"
                                                        name="note"
                                                        value="{{ old('note', $pagamento?->note) }}"
                                                        class="form-control"
                                                        placeholder="Opzionale..."
                                                    >
                                                </div>
                                            </div>

                                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-between align-items-sm-center pt-2 border-top">
                                                <div class="d-flex flex-wrap gap-2">
                                                    @if ($giaPagato)
                                                        <a href="{{ route('pagamenti.ricevuta', $pagamento) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-2 py-sm-1 px-3">
                                                            <i class="bi bi-printer me-1"></i> Stampa Ricevuta
                                                        </a>
                                                        <button
                                                            type="submit"
                                                            form="form-toggle-ricevuta-{{ $pagamento->id }}"
                                                            class="btn btn-sm {{ $pagamento->ricevuta_disponibile ? 'btn-outline-success' : 'btn-outline-dark' }} py-2 py-sm-1 px-3"
                                                            title="{{ $pagamento->ricevuta_disponibile ? 'Clicca per nascondere la ricevuta alla famiglia' : 'Clicca per rendere disponibile la ricevuta nell\'Area Famiglie' }}"
                                                        >
                                                            <i class="bi {{ $pagamento->ricevuta_disponibile ? 'bi-eye-fill' : 'bi-eye-slash' }} me-1"></i>
                                                            {{ $pagamento->ricevuta_disponibile ? 'Visibile Famiglia' : 'Pubblica Ricevuta' }}
                                                        </button>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-outline-secondary py-2 py-sm-1 px-3" disabled>
                                                            <i class="bi bi-printer me-1"></i> Stampa Ricevuta
                                                        </button>
                                                    @endif
                                                </div>

                                                <div class="d-flex gap-2">
                                                    @if ($giaPagato && $isMeseModificabile)
                                                        <button
                                                            type="submit"
                                                            form="form-annulla-{{ $pagamento->id }}"
                                                            class="btn btn-sm btn-outline-danger flex-fill py-2 py-sm-1 px-3"
                                                            onclick="return confirm('Confermi l\'annullamento del pagamento per {{ addslashes($bambino->nome) }}?');"
                                                        >
                                                            Annulla
                                                        </button>
                                                    @endif

                                                    @if ($isMeseModificabile)
                                                        <button type="submit" class="btn btn-sm {{ $giaPagato ? 'btn-success' : 'btn-primary' }} flex-fill py-2 py-sm-1 px-3">
                                                            {{ $giaPagato ? 'Aggiorna' : 'Registra' }}
                                                        </button>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-secondary flex-fill py-2 py-sm-1 px-3" disabled>
                                                            <i class="bi bi-lock me-1"></i> Bloccato
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </form>

                                        @if ($giaPagato)
                                            <form id="form-toggle-ricevuta-{{ $pagamento->id }}" action="{{ route('pagamenti.toggle-ricevuta', $pagamento) }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                                        @endif

                                        @if ($giaPagato && $isMeseModificabile)
                                            <form id="form-annulla-{{ $pagamento->id }}" action="{{ route('pagamenti.destroy', $pagamento) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layout>
