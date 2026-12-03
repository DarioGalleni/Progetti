@php
    $piattoAttuale = $pastoOggi?->piatto ?? '';
    $fruttaAttuale = $pastoOggi?->frutta ?? '';
    $noteAttuali = $pastoOggi?->note ?? '';
    $isPiattoPredefinito = in_array($piattoAttuale, $piattiPredefiniti, true);
    $isFruttaPredefinita = in_array($fruttaAttuale, $fruttaPredefinita, true);

    $piattoSceltaVal = old('piatto_scelta', $isPiattoPredefinito ? $piattoAttuale : '');
    $piattoManualeVal = old('piatto_manuale', (! $isPiattoPredefinito && $piattoAttuale !== '') ? $piattoAttuale : '');
    $fruttaSceltaVal = old('frutta_scelta', $isFruttaPredefinita ? $fruttaAttuale : '');
    $fruttaManualeVal = old('frutta_manuale', (! $isFruttaPredefinita && $fruttaAttuale !== '') ? $fruttaAttuale : '');
    $noteVal = old('note', $noteAttuali);
@endphp

<x-layout title="Gestione Pasti e Menu - Gestionale Asilo Nido">
    <div class="card border shadow-sm overflow-hidden mb-3 mb-md-4">
        <div class="row g-0 align-items-center">
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/nido-pasti.jpg') }}"
                    alt="Servizio mensa asilo nido"
                    class="w-100 h-100 object-fit-cover"
                    style="max-height: 150px;"
                >
            </div>
            <div class="col-12 col-md-8">
                <div class="card-body py-3 px-3 px-md-4">
                    <span class="badge bg-nido-sage mb-1">Servizio Mensa</span>
                    <h1 class="h4 fw-bold mb-1">Menu Giornaliero &mdash; {{ $oggi->format('d/m/Y') }}</h1>
                    <p class="text-muted small mb-0">Scelta unica valida per tutti i bambini. Compilazione e modifica consentite entro le ore 23:59.</p>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger mb-3 mb-md-4 small">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Compilazione Menu Unico di Oggi -->
    <div class="card border shadow-sm mb-3 mb-md-4">
        <div class="card-header bg-body-tertiary py-3 d-flex align-items-center justify-content-between gap-2">
            <h2 class="h6 fw-bold mb-0">Menu Unico per Tutti</h2>

            @if ($pastoOggi)
                <span class="badge bg-success-subtle text-success border border-success-subtle">Registrato</span>
            @else
                <span class="badge bg-secondary-subtle text-secondary border">Da inserire</span>
            @endif
        </div>

        <div class="card-body p-3 p-md-4">
            @if ($isOggiChiuso)
                <div class="alert alert-secondary small mb-3">
                    <strong>Chiusura programmata ({{ $motivoChiusuraOggi }}):</strong> la struttura risulta chiusa in calendario.
                </div>
            @endif

            @if ($pastoOggi)
                <div class="bg-body-tertiary border rounded-2 p-3 mb-4 small">
                    <div class="fw-semibold text-uppercase text-muted mb-2" style="font-size: 0.75rem;">Menu attuale del {{ $oggi->format('d/m/Y') }}</div>
                    <div class="mb-1"><strong>Piatto:</strong> {{ $piattoAttuale }}</div>
                    <div><strong>Frutta:</strong> {{ $fruttaAttuale }}</div>
                    @if ($noteAttuali)
                        <div class="text-muted mt-1"><strong>Note:</strong> {{ $noteAttuali }}</div>
                    @endif
                </div>
            @endif

            <form action="{{ route('cibo.update-today') }}" method="POST">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label for="piatto_scelta" class="form-label fw-semibold small mb-1">Piatto</label>
                        <select id="piatto_scelta" name="piatto_scelta" class="form-select mb-2">
                            <option value="">-- Seleziona piatto --</option>
                            @foreach ($piattiPredefiniti as $piattoOpt)
                                <option value="{{ $piattoOpt }}" @selected($piattoSceltaVal === $piattoOpt)>
                                    {{ $piattoOpt }}
                                </option>
                            @endforeach
                        </select>
                        <input
                            type="text"
                            name="piatto_manuale"
                            value="{{ $piattoManualeVal }}"
                            class="form-control"
                            placeholder="Oppure inserisci piatto manualmente..."
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="frutta_scelta" class="form-label fw-semibold small mb-1">Frutta</label>
                        <select id="frutta_scelta" name="frutta_scelta" class="form-select mb-2">
                            <option value="">-- Seleziona frutta --</option>
                            @foreach ($fruttaPredefinita as $fruttaOpt)
                                <option value="{{ $fruttaOpt }}" @selected($fruttaSceltaVal === $fruttaOpt)>
                                    {{ $fruttaOpt }}
                                </option>
                            @endforeach
                        </select>
                        <input
                            type="text"
                            name="frutta_manuale"
                            value="{{ $fruttaManualeVal }}"
                            class="form-control"
                            placeholder="Oppure inserisci frutta manualmente..."
                        >
                    </div>

                    <div class="col-12">
                        <label for="note" class="form-label fw-semibold small mb-1">Note</label>
                        <input
                            id="note"
                            type="text"
                            name="note"
                            value="{{ $noteVal }}"
                            class="form-control"
                            placeholder="Note opzionali sul menu del giorno..."
                        >
                    </div>
                </div>

                <div class="d-grid d-sm-flex justify-content-sm-end pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4">
                        Salva Menu per Tutti
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
