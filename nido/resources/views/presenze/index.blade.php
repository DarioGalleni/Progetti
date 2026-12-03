<x-layout title="Registro Presenze e Calendario - Gestionale Asilo Nido">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2 mb-3 mb-md-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Registro Presenze &mdash; {{ $oggi->format('d/m/Y') }}</h1>
            <p class="text-muted small mb-0">
                Aggiornamento odierno entro le 23:59 &bull; Anno Educativo 01/09/2026 &ndash; 31/07/2027
            </p>
        </div>

        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary py-2 py-sm-1 px-3" data-bs-toggle="modal" data-bs-target="#modalGestioneChiusure">
                <i class="bi bi-calendar-x me-1"></i> Gestisci Date Chiusura
            </button>

            <div class="d-flex align-items-center justify-content-center gap-3 px-3 py-2 py-sm-1 bg-white border rounded-2 small">
                <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-green"></span> Presente</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-red"></span> Assente</span>
                <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-black"></span> Chiuso</span>
            </div>
        </div>
    </div>

    @if ($isOggiChiuso)
        <div class="alert alert-secondary d-flex align-items-center gap-2 mb-3 mb-md-4 small">
            <i class="bi bi-lock-fill flex-shrink-0"></i>
            <div>
                <strong>Struttura chiusa ({{ $motivoChiusuraOggi ?? 'Chiusura programmata' }}):</strong>
                le presenze odierne non sono modificabili.
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-3 mb-md-4 small">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Presenze Odierne -->
    <div class="card border shadow-sm mb-3 mb-md-4">
        @if ($bambini->isEmpty())
            <div class="card-body p-4 text-center">
                <p class="text-muted mb-3">Nessun bambino iscritto in archivio.</p>
                <a href="{{ route('bambini.create') }}" class="btn btn-dark">Iscrivi Bambino</a>
            </div>
        @else
            <!-- Desktop -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 ps-3">Bambino</th>
                            <th class="py-3">Data di Nascita</th>
                            <th class="py-3">Stato ({{ $oggi->format('d/m/Y') }})</th>
                            <th class="py-3 pe-3 text-end">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bambini as $bambino)
                            @php
                                $statoOggi = $presenzeOggiPerBambino[$bambino->id] ?? ($isOggiChiuso ? 'chiuso' : 'non_registrato');
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-nido-sage fw-bold flex-shrink-0" style="width: 36px; height: 36px; font-size: 0.82rem;">
                                            {{ strtoupper(substr($bambino->nome, 0, 1) . substr($bambino->cognome, 0, 1)) }}
                                        </span>
                                        <a href="{{ route('bambini.show', $bambino) }}" class="fw-semibold text-decoration-none text-dark">
                                            {{ $bambino->nome }} {{ $bambino->cognome }}
                                        </a>
                                    </div>
                                </td>
                                <td class="text-secondary">{{ $bambino->data_di_nascita->format('d/m/Y') }}</td>
                                <td>
                                    @if ($statoOggi === 'presente')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
                                            <span class="nido-dot nido-dot-green"></span> Presente
                                        </span>
                                    @elseif ($statoOggi === 'assente')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
                                            <span class="nido-dot nido-dot-red"></span> Assente
                                        </span>
                                    @elseif ($statoOggi === 'chiuso')
                                        <span class="badge bg-secondary-subtle text-dark border d-inline-flex align-items-center gap-1 py-1 px-2">
                                            <span class="nido-dot nido-dot-black"></span> Asilo Chiuso
                                        </span>
                                    @else
                                        <span class="badge bg-light text-secondary border d-inline-flex align-items-center gap-1 py-1 px-2">
                                            <span class="nido-dot nido-dot-empty"></span> Non registrato
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-3 text-end">
                                    <div class="d-inline-flex gap-2 justify-content-end">
                                        @if ($isOggiChiuso)
                                            <button type="button" class="btn btn-sm btn-secondary" disabled>
                                                <i class="bi bi-lock me-1"></i> Bloccato
                                            </button>
                                        @else
                                            <form action="{{ route('presenze.update-today', $bambino) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="stato" value="presente">
                                                <button type="submit" class="btn btn-sm {{ $statoOggi === 'presente' ? 'btn-success' : 'btn-outline-success' }}">
                                                    Presente
                                                </button>
                                            </form>

                                            <form action="{{ route('presenze.update-today', $bambino) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="stato" value="assente">
                                                <button type="submit" class="btn btn-sm {{ $statoOggi === 'assente' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                    Assente
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('bambini.show', $bambino) }}" class="btn btn-sm btn-outline-secondary">Storico</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile -->
            <div class="list-group list-group-flush d-md-none">
                @foreach ($bambini as $bambino)
                    @php
                        $statoOggi = $presenzeOggiPerBambino[$bambino->id] ?? ($isOggiChiuso ? 'chiuso' : 'non_registrato');
                    @endphp
                    <div class="list-group-item p-3">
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

                            @if ($statoOggi === 'presente')
                                <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
                                    <span class="nido-dot nido-dot-green"></span> Presente
                                </span>
                            @elseif ($statoOggi === 'assente')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
                                    <span class="nido-dot nido-dot-red"></span> Assente
                                </span>
                            @elseif ($statoOggi === 'chiuso')
                                <span class="badge bg-secondary-subtle text-dark border d-inline-flex align-items-center gap-1 py-1 px-2">
                                    <span class="nido-dot nido-dot-black"></span> Chiuso
                                </span>
                            @else
                                <span class="badge bg-light text-secondary border d-inline-flex align-items-center gap-1 py-1 px-2">
                                    <span class="nido-dot nido-dot-empty"></span> In attesa
                                </span>
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            @if ($isOggiChiuso)
                                <button type="button" class="btn btn-sm btn-secondary w-100 py-2" disabled>
                                    <i class="bi bi-lock me-1"></i> Asilo Chiuso
                                </button>
                            @else
                                <form action="{{ route('presenze.update-today', $bambino) }}" method="POST" class="flex-fill">
                                    @csrf
                                    <input type="hidden" name="stato" value="presente">
                                    <button type="submit" class="btn btn-sm {{ $statoOggi === 'presente' ? 'btn-success' : 'btn-outline-success' }} w-100 py-2">
                                        Presente
                                    </button>
                                </form>

                                <form action="{{ route('presenze.update-today', $bambino) }}" method="POST" class="flex-fill">
                                    @csrf
                                    <input type="hidden" name="stato" value="assente">
                                    <button type="submit" class="btn btn-sm {{ $statoOggi === 'assente' ? 'btn-danger' : 'btn-outline-danger' }} w-100 py-2">
                                        Assente
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('bambini.show', $bambino) }}" class="btn btn-sm btn-outline-secondary px-3 py-2" title="Scheda">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Chiusure Straordinarie -->
    <div class="modal fade" id="modalGestioneChiusure" tabindex="-1" aria-labelledby="modalGestioneChiusureLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalGestioneChiusureLabel">Date di Chiusura Straordinaria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                </div>
                <div class="modal-body bg-body-tertiary">
                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">Aggiungi Chiusura</h6>
                                    <form action="{{ route('presenze.chiusure.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small mb-1">Data</label>
                                            <input
                                                type="date"
                                                name="data"
                                                class="form-control"
                                                min="{{ \App\Support\CalendarioNido::INIZIO_ANNO }}"
                                                max="{{ \App\Support\CalendarioNido::FINE_ANNO }}"
                                                required
                                            >
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small mb-1">Motivo</label>
                                            <input
                                                type="text"
                                                name="motivo"
                                                class="form-control"
                                                placeholder="Es. Ponte, Formazione personale..."
                                                required
                                            >
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 py-2">Salva Chiusura</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-7">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h6 class="fw-bold mb-0">Chiusure Inserite</h6>
                                        <span class="badge text-bg-secondary">{{ $chiusureStraordinarieElenco->count() }}</span>
                                    </div>

                                    @if ($chiusureStraordinarieElenco->isEmpty())
                                        <p class="text-muted small text-center my-4">Nessuna chiusura straordinaria inserita.</p>
                                    @else
                                        <div class="table-responsive" style="max-height: 260px;">
                                            <table class="table table-sm align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Data</th>
                                                        <th>Motivo</th>
                                                        <th class="text-end">Azione</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($chiusureStraordinarieElenco as $chiusura)
                                                        <tr>
                                                            <td class="small fw-semibold text-nowrap">{{ $chiusura->data->format('d/m/Y') }}</td>
                                                            <td class="small text-muted">{{ $chiusura->motivo }}</td>
                                                            <td class="text-end">
                                                                <form action="{{ route('presenze.chiusure.destroy', $chiusura) }}" method="POST" onsubmit="return confirm('Rimuovere questa chiusura?');" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Elimina">
                                                                        <i class="bi bi-trash3"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Chiudi</button>
                </div>
            </div>
        </div>
    </div>
</x-layout>
