@php
    $apriAnagrafica = session('retta_aggiornata') || $errors->has('retta_mensile');
@endphp

<x-layout title="Scheda {{ $bambino->nome }} {{ $bambino->cognome }} - Gestionale Asilo Nido">
    <!-- Barra azioni -->
    <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <a href="{{ route('bambini.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Elenco Bambini
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('bambini.edit', $bambino) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil me-1"></i> Modifica
            </a>
            <form action="{{ route('bambini.destroy', $bambino) }}" method="POST" class="d-inline" onsubmit="return confirm('Confermi la rimozione della scheda di {{ addslashes($bambino->nome . ' ' . $bambino->cognome) }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash3 me-1"></i> Elimina
                </button>
            </form>
        </div>
    </div>

    <!-- Intestazione Scheda + Tendina Anagrafica -->
    <div class="card border shadow-sm mb-3 mb-md-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-nido-sage fw-bold flex-shrink-0" style="width: 52px; height: 52px; font-size: 1.15rem;">
                        {{ strtoupper(substr($bambino->nome, 0, 1) . substr($bambino->cognome, 0, 1)) }}
                    </span>
                    <div>
                        <div class="small text-muted text-uppercase fw-semibold">Scheda Anagrafica Bambino</div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                            <h1 class="h4 fw-bold mb-0">{{ $bambino->nome }} {{ $bambino->cognome }}</h1>
                            <button
                                class="btn btn-sm btn-primary"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseAnagraficaDettagli"
                                aria-expanded="{{ $apriAnagrafica ? 'true' : 'false' }}"
                                aria-controls="collapseAnagraficaDettagli"
                            >
                                <i class="bi bi-chevron-down me-1"></i> Anagrafica
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Stato presenza odierna -->
                <div class="d-flex align-items-center justify-content-between justify-content-md-end gap-2 px-3 py-2 bg-body-tertiary border rounded-2">
                    <span class="small fw-semibold text-muted">Oggi {{ now()->format('d/m/Y') }}:</span>
                    @if ($presenzaOggi?->stato === 'presente')
                        <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
                            <span class="nido-dot nido-dot-green"></span> Presente
                        </span>
                    @elseif ($presenzaOggi?->stato === 'assente')
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
                            <span class="nido-dot nido-dot-red"></span> Assente
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary border d-inline-flex align-items-center gap-1 py-1 px-2">
                            <span class="nido-dot nido-dot-empty"></span> Non registrato
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Dettagli Anagrafica -->
        <div class="collapse{{ $apriAnagrafica ? ' show' : '' }}" id="collapseAnagraficaDettagli">
            <div class="card-body border-top p-3 p-md-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Nome</div>
                            <div class="fw-semibold mt-1">{{ $bambino->nome }}</div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Cognome</div>
                            <div class="fw-semibold mt-1">{{ $bambino->cognome }}</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Data di Nascita</div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                <span class="fw-semibold">{{ $bambino->data_di_nascita->format('d/m/Y') }}</span>
                                <span class="badge text-bg-light border text-dark fw-normal">{{ $bambino->eta_dettagliata }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Luogo di Nascita</div>
                            <div class="fw-semibold mt-1">{{ $bambino->luogo_di_nascita }}</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Codice Fiscale</div>
                            <div class="fw-semibold font-monospace text-uppercase mt-1">{{ $bambino->codice_fiscale ?: 'Non indicato' }}</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="small text-uppercase text-muted fw-semibold">Frequenza e Retta Mensile</div>
                                    <div class="fw-semibold mt-1">{{ $bambino->etichettaFrequenza() }}</div>
                                </div>
                                <span class="badge text-bg-dark py-2 px-3">
                                    &euro; {{ number_format($bambino->rettaMensileStandard(), 2, ',', '.') }}/mese
                                </span>
                            </div>

                            <form action="{{ route('bambini.update-retta', $bambino) }}" method="POST" class="mt-3 pt-2 border-top">
                                @csrf
                                @method('PATCH')

                                <label for="retta_mensile_show" class="form-label small text-muted fw-semibold mb-1">
                                    Modifica Retta Mensile (&euro;/mese)
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">&euro;</span>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="retta_mensile_show"
                                        name="retta_mensile"
                                        value="{{ old('retta_mensile', number_format($bambino->rettaMensileStandard(), 2, '.', '')) }}"
                                        class="form-control @error('retta_mensile') is-invalid @enderror"
                                        placeholder="{{ number_format($bambino->rettaMensilePredefinita(), 2, '.', '') }}"
                                    >
                                    <button type="submit" class="btn btn-primary px-3">Salva</button>
                                </div>
                                @error('retta_mensile')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text mt-1" style="font-size: 0.75rem;">
                                    Tariffa standard: &euro; {{ number_format($bambino->rettaMensilePredefinita(), 2, ',', '.') }}/mese (lascia vuoto per ripristinarla).
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Contatti Genitori -->
                    <div class="col-12 pt-2">
                        <h2 class="small fw-bold text-uppercase text-muted border-bottom pb-2 mb-0">Contatti Genitori</h2>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Padre</div>
                            <div class="fw-semibold mt-1 mb-2">{{ $bambino->nome_padre ?? 'Non specificato' }}</div>
                            @if ($bambino->telefono_padre)
                                @php
                                    $digitsPadre = preg_replace('/\D+/', '', $bambino->telefono_padre);
                                    if (str_starts_with($digitsPadre, '0039')) {
                                        $digitsPadre = substr($digitsPadre, 2);
                                    }
                                    $waPadre = str_starts_with($digitsPadre, '39') && strlen($digitsPadre) > 10
                                        ? $digitsPadre
                                        : '39' . $digitsPadre;
                                @endphp
                                <div class="d-grid gap-2 d-sm-flex">
                                    <a href="tel:{{ $bambino->telefono_padre }}" class="btn btn-sm btn-outline-secondary py-2 py-sm-1">
                                        <i class="bi bi-telephone me-1"></i> {{ $bambino->telefono_padre }}
                                    </a>
                                    <a
                                        href="https://wa.me/{{ $waPadre }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-sm text-white py-2 py-sm-1"
                                        style="background-color: #25D366; border-color: #25D366;"
                                    >
                                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                    </a>
                                </div>
                            @else
                                <span class="text-muted small">Nessun recapito telefonico</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Madre</div>
                            <div class="fw-semibold mt-1 mb-2">{{ $bambino->nome_madre ?? 'Non specificata' }}</div>
                            @if ($bambino->telefono_madre)
                                @php
                                    $digitsMadre = preg_replace('/\D+/', '', $bambino->telefono_madre);
                                    if (str_starts_with($digitsMadre, '0039')) {
                                        $digitsMadre = substr($digitsMadre, 2);
                                    }
                                    $waMadre = str_starts_with($digitsMadre, '39') && strlen($digitsMadre) > 10
                                        ? $digitsMadre
                                        : '39' . $digitsMadre;
                                @endphp
                                <div class="d-grid gap-2 d-sm-flex">
                                    <a href="tel:{{ $bambino->telefono_madre }}" class="btn btn-sm btn-outline-secondary py-2 py-sm-1">
                                        <i class="bi bi-telephone me-1"></i> {{ $bambino->telefono_madre }}
                                    </a>
                                    <a
                                        href="https://wa.me/{{ $waMadre }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-sm text-white py-2 py-sm-1"
                                        style="background-color: #25D366; border-color: #25D366;"
                                    >
                                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                    </a>
                                </div>
                            @else
                                <span class="text-muted small">Nessun recapito telefonico</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 bg-body-tertiary border rounded-2">
                            <div class="small text-uppercase text-muted fw-semibold">Email Famiglia</div>
                            @if ($bambino->email_genitori)
                                <a href="mailto:{{ $bambino->email_genitori }}" class="fw-semibold text-decoration-none text-dark d-inline-block mt-1 text-break">
                                    <i class="bi bi-envelope me-1 text-muted"></i> {{ $bambino->email_genitori }}
                                </a>
                            @else
                                <span class="text-muted small">Non registrata</span>
                            @endif
                        </div>
                    </div>

                    <!-- Dati ISEE -->
                    <div class="col-12 pt-2">
                        <h2 class="small fw-bold text-uppercase text-muted border-bottom pb-2 mb-0">Situazione ISEE e Agevolazioni (INPS / Regione Toscana)</h2>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">ISEE Minorenni</div>
                            <div class="fw-semibold mt-1">
                                @if ($bambino->isee_valore !== null)
                                    &euro; {{ number_format((float) $bambino->isee_valore, 2, ',', '.') }}
                                @else
                                    <span class="text-muted fw-normal">Non dichiarato</span>
                                @endif
                            </div>
                            <div class="small text-muted mt-1">{{ $agevolazioni['fascia_isee_label'] }}</div>
                            @if ($bambino->isee_protocollo || $bambino->isee_scadenza)
                                <div class="small text-muted mt-2 pt-2 border-top">
                                    @if ($bambino->isee_protocollo)
                                        <div class="text-break">Prot.: <span class="font-monospace text-dark">{{ $bambino->isee_protocollo }}</span></div>
                                    @endif
                                    @if ($bambino->isee_scadenza)
                                        <div>Scadenza: {{ $bambino->isee_scadenza->format('d/m/Y') }}</div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Bonus Nido INPS</div>
                            <div class="fw-semibold mt-1">
                                &euro; {{ number_format($agevolazioni['bonus_inps_mensile'], 2, ',', '.') }} <span class="small fw-normal text-muted">/mese</span>
                            </div>
                            <div class="small text-muted mt-1">
                                Max annuo: &euro; {{ number_format($agevolazioni['bonus_inps_annuo'], 2, ',', '.') }} (11 mesi)
                            </div>
                            <div class="small text-muted mt-1">{{ $agevolazioni['categoria_nascita'] }}</div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-body-tertiary border rounded-2 h-100">
                            <div class="small text-uppercase text-muted fw-semibold">Nidi Gratis Regione Toscana</div>
                            @if ($agevolazioni['nidi_gratis_idoneo'])
                                <div class="fw-semibold text-success mt-1">
                                    Fino a &euro; {{ number_format($agevolazioni['nidi_gratis_massimale_mensile'], 2, ',', '.') }} <span class="small fw-normal text-muted">/mese</span>
                                </div>
                                <div class="small text-muted mt-1">
                                    Idoneo (ISEE &le; 40.000 &euro;). Copre la quota eccedente il Bonus INPS.
                                </div>
                            @else
                                <div class="text-muted mt-1">Non applicabile</div>
                                <div class="small text-muted mt-1">Richiesto ISEE Minorenni &le; 40.000 &euro;.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ACCORDION 1: PRESENZE -->
    <div class="accordion shadow-sm mb-3" id="accordionSezionePresenze">
        <div class="accordion-item border">
            <h2 class="accordion-header" id="headingPresenzePrincipale">
                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePresenzePrincipale" aria-expanded="false" aria-controls="collapsePresenzePrincipale">
                    <i class="bi bi-calendar3 me-2 text-muted"></i> Presenze e Assenze (Mese per Mese)
                </button>
            </h2>

            <div id="collapsePresenzePrincipale" class="accordion-collapse collapse" aria-labelledby="headingPresenzePrincipale" data-bs-parent="#accordionSezionePresenze">
                <div class="accordion-body p-2 p-md-3 bg-body-tertiary">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 small text-muted px-1">
                        <span>Storico presenze di {{ $bambino->nome }}</span>
                        <div class="d-flex flex-wrap gap-3">
                            <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-green"></span> Presente</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-red"></span> Assente</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-black"></span> Chiuso</span>
                        </div>
                    </div>

                    <div class="accordion" id="accordionPresenzeMesi">
                        @foreach ($mesiStorico as $indice => $mese)
                            @php
                                $collapseId = 'collapsePresenzaMese-' . $mese['chiave'];
                                $headingId = 'headingPresenzaMese-' . $mese['chiave'];
                                $aperto = $mese['is_mese_corrente'] || ($indice === 0 && ! collect($mesiStorico)->contains('is_mese_corrente', true));
                            @endphp
                            <div class="accordion-item mb-2 border rounded-2 overflow-hidden">
                                <h3 class="accordion-header" id="{{ $headingId }}">
                                    <button class="accordion-button {{ $aperto ? '' : 'collapsed' }} py-2 px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $aperto ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between w-100 me-3 gap-2">
                                            <span>{{ $mese['titolo'] }}</span>
                                            <div class="d-flex gap-2 small fw-normal text-muted">
                                                <span><span class="nido-dot nido-dot-green me-1"></span>{{ $mese['totale_presenti'] }} P</span>
                                                <span><span class="nido-dot nido-dot-red me-1"></span>{{ $mese['totale_assenti'] }} A</span>
                                                <span><span class="nido-dot nido-dot-black me-1"></span>{{ $mese['totale_chiusi'] }} C</span>
                                            </div>
                                        </div>
                                    </button>
                                </h3>

                                <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $aperto ? 'show' : '' }}" aria-labelledby="{{ $headingId }}" data-bs-parent="#accordionPresenzeMesi">
                                    <div class="accordion-body bg-white p-2 p-md-3">
                                        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-2">
                                            @foreach ($mese['giorni'] as $giorno)
                                                <div class="col">
                                                    <div class="p-2 rounded-2 h-100 {{ $giorno['is_oggi'] ? 'border border-2 border-dark' : 'border' }} {{ $giorno['stato'] === 'chiuso' ? 'bg-body-tertiary' : 'bg-white' }}">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="fw-semibold small">{{ $giorno['giorno'] }}</span>
                                                            <span class="text-muted" style="font-size: 0.72rem;">{{ $giorno['nome_giorno'] }}</span>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-1 mt-1">
                                                            @if ($giorno['stato'] === 'presente')
                                                                <span class="nido-dot nido-dot-green"></span>
                                                                <span class="small text-success">Presente</span>
                                                            @elseif ($giorno['stato'] === 'assente')
                                                                <span class="nido-dot nido-dot-red"></span>
                                                                <span class="small text-danger">Assente</span>
                                                            @elseif ($giorno['stato'] === 'chiuso')
                                                                <span class="nido-dot nido-dot-black"></span>
                                                                <span class="small text-secondary text-truncate" title="{{ $giorno['motivo_chiusura'] }}">{{ $giorno['motivo_chiusura'] ?? 'Chiuso' }}</span>
                                                            @else
                                                                <span class="nido-dot nido-dot-empty"></span>
                                                                <span class="small text-muted">&mdash;</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ACCORDION 2: PASTI -->
    <div class="accordion shadow-sm mb-3" id="accordionSezioneCibo">
        <div class="accordion-item border">
            <h2 class="accordion-header" id="headingCiboPrincipale">
                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCiboPrincipale" aria-expanded="false" aria-controls="collapseCiboPrincipale">
                    <i class="bi bi-journal-text me-2 text-muted"></i> Pasti Consumati (Mese per Mese)
                </button>
            </h2>

            <div id="collapseCiboPrincipale" class="accordion-collapse collapse" aria-labelledby="headingCiboPrincipale" data-bs-parent="#accordionSezioneCibo">
                <div class="accordion-body p-2 p-md-3 bg-body-tertiary">
                    <div class="accordion" id="accordionCiboMesi">
                        @foreach ($mesiStorico as $indice => $mese)
                            @php
                                $collapseCiboId = 'collapseCiboMese-' . $mese['chiave'];
                                $headingCiboId = 'headingCiboMese-' . $mese['chiave'];
                                $apertoCibo = $mese['is_mese_corrente'] || ($indice === 0 && ! collect($mesiStorico)->contains('is_mese_corrente', true));
                                $pastiMese = collect($mese['giorni'])->filter(fn($g) => $g['pasto'] !== null);
                            @endphp
                            <div class="accordion-item mb-2 border rounded-2 overflow-hidden">
                                <h3 class="accordion-header" id="{{ $headingCiboId }}">
                                    <button class="accordion-button {{ $apertoCibo ? '' : 'collapsed' }} py-2 px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseCiboId }}" aria-expanded="{{ $apertoCibo ? 'true' : 'false' }}" aria-controls="{{ $collapseCiboId }}">
                                        <div class="d-flex align-items-center justify-content-between w-100 me-3">
                                            <span>{{ $mese['titolo'] }}</span>
                                            <span class="small fw-normal text-muted">{{ $pastiMese->count() }} pasti</span>
                                        </div>
                                    </button>
                                </h3>

                                <div id="{{ $collapseCiboId }}" class="accordion-collapse collapse {{ $apertoCibo ? 'show' : '' }}" aria-labelledby="{{ $headingCiboId }}" data-bs-parent="#accordionCiboMesi">
                                    <div class="accordion-body bg-white p-0 p-md-3">
                                        @if ($pastiMese->isEmpty())
                                            <div class="text-muted small text-center py-3">Nessun pasto registrato per questo mese.</div>
                                        @else
                                            <div class="table-responsive d-none d-md-block">
                                                <table class="table table-sm table-hover align-middle mb-0">
                                                    <thead class="table-light small text-uppercase text-muted">
                                                        <tr>
                                                            <th style="width: 140px;">Data</th>
                                                            <th>Piatto</th>
                                                            <th>Frutta</th>
                                                            <th>Note</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($pastiMese as $giornoPasto)
                                                            <tr>
                                                                <td class="small fw-semibold">{{ \Illuminate\Support\Carbon::parse($giornoPasto['data'])->format('d/m/Y') }} ({{ $giornoPasto['nome_giorno'] }})</td>
                                                                <td>{{ $giornoPasto['pasto']->piatto }}</td>
                                                                <td>{{ $giornoPasto['pasto']->frutta }}</td>
                                                                <td class="small text-muted">{{ $giornoPasto['pasto']->note ?? '-' }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="list-group list-group-flush d-md-none">
                                                @foreach ($pastiMese as $giornoPasto)
                                                    <div class="list-group-item px-3 py-2 small">
                                                        <div class="fw-semibold text-dark mb-1">{{ \Illuminate\Support\Carbon::parse($giornoPasto['data'])->format('d/m/Y') }} ({{ $giornoPasto['nome_giorno'] }})</div>
                                                        <div><span class="text-muted">Piatto:</span> {{ $giornoPasto['pasto']->piatto }}</div>
                                                        <div><span class="text-muted">Frutta:</span> {{ $giornoPasto['pasto']->frutta }}</div>
                                                        @if ($giornoPasto['pasto']->note)
                                                            <div class="text-muted mt-1">{{ $giornoPasto['pasto']->note }}</div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ACCORDION 3: SONNO -->
    <div class="accordion shadow-sm mb-3" id="accordionSezioneSonno">
        <div class="accordion-item border">
            <h2 class="accordion-header" id="headingSonnoPrincipale">
                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSonnoPrincipale" aria-expanded="false" aria-controls="collapseSonnoPrincipale">
                    <i class="bi bi-clock-history me-2 text-muted"></i> Sonno e Riposo (Mese per Mese)
                </button>
            </h2>

            <div id="collapseSonnoPrincipale" class="accordion-collapse collapse" aria-labelledby="headingSonnoPrincipale" data-bs-parent="#accordionSezioneSonno">
                <div class="accordion-body p-2 p-md-3 bg-body-tertiary">
                    <div class="accordion" id="accordionSonnoMesi">
                        @foreach ($mesiStorico as $indice => $mese)
                            @php
                                $collapseSonnoId = 'collapseSonnoMese-' . $mese['chiave'];
                                $headingSonnoId = 'headingSonnoMese-' . $mese['chiave'];
                                $apertoSonno = $mese['is_mese_corrente'] || ($indice === 0 && ! collect($mesiStorico)->contains('is_mese_corrente', true));
                                $sonniMese = collect($mese['giorni'])->filter(fn($g) => $g['sonno'] !== null);
                            @endphp
                            <div class="accordion-item mb-2 border rounded-2 overflow-hidden">
                                <h3 class="accordion-header" id="{{ $headingSonnoId }}">
                                    <button class="accordion-button {{ $apertoSonno ? '' : 'collapsed' }} py-2 px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseSonnoId }}" aria-expanded="{{ $apertoSonno ? 'true' : 'false' }}" aria-controls="{{ $collapseSonnoId }}">
                                        <div class="d-flex align-items-center justify-content-between w-100 me-3">
                                            <span>{{ $mese['titolo'] }}</span>
                                            <span class="small fw-normal text-muted">{{ $sonniMese->count() }} registrazioni</span>
                                        </div>
                                    </button>
                                </h3>

                                <div id="{{ $collapseSonnoId }}" class="accordion-collapse collapse {{ $apertoSonno ? 'show' : '' }}" aria-labelledby="{{ $headingSonnoId }}" data-bs-parent="#accordionSonnoMesi">
                                    <div class="accordion-body bg-white p-0 p-md-3">
                                        @if ($sonniMese->isEmpty())
                                            <div class="text-muted small text-center py-3">Nessun dato sul sonno registrato per questo mese.</div>
                                        @else
                                            <div class="table-responsive d-none d-md-block">
                                                <table class="table table-sm table-hover align-middle mb-0">
                                                    <thead class="table-light small text-uppercase text-muted">
                                                        <tr>
                                                            <th style="width: 140px;">Data</th>
                                                            <th>Mattina</th>
                                                            <th>Pomeriggio</th>
                                                            <th>Note</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($sonniMese as $giornoSonno)
                                                            <tr>
                                                                <td class="small fw-semibold">{{ \Illuminate\Support\Carbon::parse($giornoSonno['data'])->format('d/m/Y') }} ({{ $giornoSonno['nome_giorno'] }})</td>
                                                                <td>{{ $giornoSonno['sonno']->ore_mattina ?? '-' }}</td>
                                                                <td>{{ $giornoSonno['sonno']->ore_pomeriggio ?? '-' }}</td>
                                                                <td class="small text-muted">{{ $giornoSonno['sonno']->note ?? '-' }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="list-group list-group-flush d-md-none">
                                                @foreach ($sonniMese as $giornoSonno)
                                                    <div class="list-group-item px-3 py-2 small">
                                                        <div class="fw-semibold text-dark mb-1">{{ \Illuminate\Support\Carbon::parse($giornoSonno['data'])->format('d/m/Y') }} ({{ $giornoSonno['nome_giorno'] }})</div>
                                                        <div class="d-flex gap-3">
                                                            <span><span class="text-muted">Mattina:</span> {{ $giornoSonno['sonno']->ore_mattina ?? '-' }}</span>
                                                            <span><span class="text-muted">Pomeriggio:</span> {{ $giornoSonno['sonno']->ore_pomeriggio ?? '-' }}</span>
                                                        </div>
                                                        @if ($giornoSonno['sonno']->note)
                                                            <div class="text-muted mt-1">{{ $giornoSonno['sonno']->note }}</div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ACCORDION 4: PAGAMENTI -->
    <div class="accordion shadow-sm mb-4" id="accordionSezionePagamenti">
        <div class="accordion-item border">
            <h2 class="accordion-header" id="headingPagamentiPrincipale">
                <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePagamentiPrincipale" aria-expanded="false" aria-controls="collapsePagamentiPrincipale">
                    <i class="bi bi-receipt me-2 text-muted"></i> Stato Pagamenti e Rette (Mese per Mese)
                </button>
            </h2>

            <div id="collapsePagamentiPrincipale" class="accordion-collapse collapse" aria-labelledby="headingPagamentiPrincipale" data-bs-parent="#accordionSezionePagamenti">
                <div class="accordion-body p-2 p-md-3 bg-body-tertiary">
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                        @foreach ($mesiStorico as $mese)
                            @php
                                $pagamento = $mese['pagamento'] ?? null;
                                $fineMese = \Illuminate\Support\Carbon::createFromFormat('Y-m', $mese['chiave'])->endOfMonth();
                                $modificabile = now()->lessThanOrEqualTo($fineMese);
                            @endphp
                            <div class="col">
                                <div class="card h-100 border">
                                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <h6 class="fw-semibold mb-0">{{ $mese['titolo'] }}</h6>
                                                @if ($pagamento)
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Pagato</span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary border">In attesa</span>
                                                @endif
                                            </div>

                                            @if ($pagamento)
                                                <div class="fs-5 fw-bold font-monospace my-2">
                                                    &euro; {{ number_format($pagamento->importo, 2, ',', '.') }}
                                                </div>
                                                <div class="small text-muted">
                                                    Data: <strong class="text-dark">{{ $pagamento->data_pagamento ? \Illuminate\Support\Carbon::parse($pagamento->data_pagamento)->format('d/m/Y') : '-' }}</strong>
                                                </div>
                                                <div class="small text-muted">
                                                    Metodo: <strong class="text-dark">{{ $pagamento->metodo_pagamento ?? '-' }}</strong>
                                                </div>
                                                @if ($pagamento->note)
                                                    <div class="small text-muted mt-1">{{ $pagamento->note }}</div>
                                                @endif
                                            @else
                                                <p class="text-muted small mt-2 mb-0">Nessun pagamento registrato.</p>
                                            @endif
                                        </div>

                                        <div class="mt-3 pt-2 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                                            @if ($pagamento && $modificabile)
                                                <form action="{{ route('pagamenti.destroy', $pagamento) }}" method="POST" onsubmit="return confirm('Annullare il pagamento di {{ $mese['titolo'] }} per {{ addslashes($bambino->nome) }}?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Annulla</button>
                                                </form>
                                            @elseif (! $modificabile)
                                                <span class="small text-muted"><i class="bi bi-lock me-1"></i>Chiuso</span>
                                            @endif

                                            <div class="ms-auto d-flex gap-2">
                                                @if ($pagamento)
                                                    <a href="{{ route('pagamenti.ricevuta', $pagamento) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                        <i class="bi bi-printer me-1"></i> Ricevuta
                                                    </a>
                                                @endif
                                                <a href="{{ route('pagamenti.index', ['mese' => $mese['chiave']]) }}" class="btn btn-sm btn-outline-secondary">
                                                    {{ $modificabile ? 'Gestisci' : 'Vedi' }}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
