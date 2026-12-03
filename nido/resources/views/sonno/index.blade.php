<x-layout title="Gestione Sonno e Riposo - Gestionale Asilo Nido">
    <div class="card border shadow-sm overflow-hidden mb-3 mb-md-4">
        <div class="row g-0 align-items-center">
            <div class="col-12 col-md-4">
                <img
                    src="{{ asset('images/nido-riposo.jpg') }}"
                    alt="Angolo riposo asilo nido"
                    class="w-100 h-100 object-fit-cover"
                    style="max-height: 150px;"
                >
            </div>
            <div class="col-12 col-md-8">
                <div class="card-body py-3 px-3 px-md-4">
                    <span class="badge bg-nido-sage mb-1">Riposo e Benessere</span>
                    <h1 class="h4 fw-bold mb-1">Registro Ore di Sonno &mdash; {{ $oggi->format('d/m/Y') }}</h1>
                    <p class="text-muted small mb-0">Inserimento manuale mattina e pomeriggio consentito entro le ore 23:59.</p>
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

    <!-- Compilazione Sonno di Oggi -->
    <div class="card border shadow-sm mb-3 mb-md-4">
        <div class="card-header bg-body-tertiary py-3">
            <h2 class="h6 fw-bold mb-0">Riposo Giornaliero</h2>
        </div>

        <div class="card-body p-3 p-md-4">
            @if ($isOggiChiuso)
                <div class="alert alert-secondary small mb-3">
                    <strong>Chiusura programmata ({{ $motivoChiusuraOggi }}):</strong> la struttura risulta chiusa in calendario.
                </div>
            @endif

            @if ($bambini->isEmpty())
                <div class="text-center py-4">
                    <p class="text-muted mb-3">Nessun bambino iscritto in archivio.</p>
                    <a href="{{ route('bambini.create') }}" class="btn btn-dark">Iscrivi Bambino</a>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($bambini as $bambino)
                        @php
                            $sonnoOggi = $sonniOggi[$bambino->id] ?? null;
                        @endphp
                        <div class="col-12 col-xl-6">
                            <div class="card border h-100">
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
                                                    <span class="text-muted small">{{ $bambino->data_di_nascita->format('d/m/Y') }}</span>
                                                </div>
                                            </div>

                                            @if ($sonnoOggi)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Registrato</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border">Da inserire</span>
                                            @endif
                                        </div>

                                        <form action="{{ route('sonno.update-today', $bambino) }}" method="POST">
                                            @csrf

                                            <div class="row g-2 mb-3">
                                                <div class="col-12 col-sm-6">
                                                    <label class="form-label fw-semibold small mb-1">Ore Mattina</label>
                                                    <input
                                                        type="text"
                                                        name="ore_mattina"
                                                        value="{{ $sonnoOggi?->ore_mattina ?? '' }}"
                                                        class="form-control"
                                                        placeholder="Es. 1 ora / 45 min"
                                                    >
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <label class="form-label fw-semibold small mb-1">Ore Pomeriggio</label>
                                                    <input
                                                        type="text"
                                                        name="ore_pomeriggio"
                                                        value="{{ $sonnoOggi?->ore_pomeriggio ?? '' }}"
                                                        class="form-control"
                                                        placeholder="Es. 2 ore / 1h 30m"
                                                    >
                                                </div>

                                                <div class="col-12 mt-2">
                                                    <input
                                                        type="text"
                                                        name="note"
                                                        value="{{ $sonnoOggi?->note ?? '' }}"
                                                        class="form-control"
                                                        placeholder="Note opzionali..."
                                                    >
                                                </div>
                                            </div>

                                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-between pt-2 border-top">
                                                <a href="{{ route('bambini.show', $bambino) }}" class="btn btn-sm btn-outline-secondary py-2 py-sm-1 px-3">Storico</a>
                                                <button type="submit" class="btn btn-sm btn-primary py-2 py-sm-1 px-3">Salva Sonno</button>
                                            </div>
                                        </form>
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
