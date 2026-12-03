<x-layout title="Modifica {{ $bambino->nome }} {{ $bambino->cognome }} - Gestionale Asilo Nido">
    <div class="mb-3">
        <a href="{{ route('bambini.show', $bambino) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Scheda di {{ $bambino->nome }}
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border shadow-sm">
                <div class="card-header bg-body-tertiary py-3">
                    <h1 class="h5 fw-bold mb-0">Modifica Anagrafica &mdash; {{ $bambino->nome }} {{ $bambino->cognome }}</h1>
                </div>

                <div class="card-body p-3 p-md-4">
                    <form action="{{ route('bambini.update', $bambino) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="nome" class="form-label fw-semibold small mb-1">Nome</label>
                                <input
                                    type="text"
                                    id="nome"
                                    name="nome"
                                    value="{{ old('nome', $bambino->nome) }}"
                                    class="form-control @error('nome') is-invalid @enderror"
                                    required
                                >
                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="cognome" class="form-label fw-semibold small mb-1">Cognome</label>
                                <input
                                    type="text"
                                    id="cognome"
                                    name="cognome"
                                    value="{{ old('cognome', $bambino->cognome) }}"
                                    class="form-control @error('cognome') is-invalid @enderror"
                                    required
                                >
                                @error('cognome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="data_di_nascita" class="form-label fw-semibold small mb-1">Data di Nascita</label>
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2">
                                    <div class="flex-grow-1">
                                        <input
                                            type="date"
                                            id="data_di_nascita"
                                            name="data_di_nascita"
                                            value="{{ old('data_di_nascita', $bambino->data_di_nascita->format('Y-m-d')) }}"
                                            max="{{ now()->format('Y-m-d') }}"
                                            data-birth-input
                                            data-birth-target="edit-age-preview"
                                            class="form-control @error('data_di_nascita') is-invalid @enderror"
                                            required
                                        >
                                        @error('data_di_nascita')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <p id="edit-age-preview" class="badge text-bg-light border text-dark fw-semibold py-2 px-3 mb-0">
                                        <span data-age-text>{{ $bambino->eta_dettagliata }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="luogo_di_nascita" class="form-label fw-semibold small mb-1">Luogo di Nascita</label>
                                <input
                                    type="text"
                                    id="luogo_di_nascita"
                                    name="luogo_di_nascita"
                                    value="{{ old('luogo_di_nascita', $bambino->luogo_di_nascita) }}"
                                    class="form-control @error('luogo_di_nascita') is-invalid @enderror"
                                    required
                                >
                                @error('luogo_di_nascita')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="codice_fiscale" class="form-label fw-semibold small mb-1">Codice Fiscale</label>
                                <input
                                    type="text"
                                    id="codice_fiscale"
                                    name="codice_fiscale"
                                    value="{{ old('codice_fiscale', $bambino->codice_fiscale) }}"
                                    class="form-control text-uppercase font-monospace"
                                >
                            </div>

                            <div class="col-12 col-md-8">
                                <label for="frequenza" class="form-label fw-semibold small mb-1">Frequenza e Orario</label>
                                <select
                                    id="frequenza"
                                    name="frequenza"
                                    class="form-select @error('frequenza') is-invalid @enderror"
                                    required
                                >
                                    <option value="tempo_corto" {{ old('frequenza', $bambino->frequenza) === 'tempo_corto' ? 'selected' : '' }}>
                                        Tempo Corto (solo mattina)
                                    </option>
                                    <option value="tempo_lungo" {{ old('frequenza', $bambino->frequenza ?? 'tempo_lungo') === 'tempo_lungo' ? 'selected' : '' }}>
                                        Tempo Lungo (mattina e pomeriggio)
                                    </option>
                                </select>
                                @error('frequenza')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="retta_mensile" class="form-label fw-semibold small mb-1">Retta Mensile (&euro;/mese)</label>
                                <div class="input-group">
                                    <span class="input-group-text">&euro;</span>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="retta_mensile"
                                        name="retta_mensile"
                                        value="{{ old('retta_mensile', $bambino->retta_mensile !== null ? number_format((float) $bambino->retta_mensile, 2, '.', '') : '') }}"
                                        class="form-control @error('retta_mensile') is-invalid @enderror"
                                        placeholder="{{ number_format($bambino->rettaMensilePredefinita(), 2, '.', '') }}"
                                    >
                                </div>
                                @error('retta_mensile')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text" style="font-size: 0.75rem;">Lascia vuoto per tariffa standard.</div>
                            </div>

                            <div class="col-12 pt-2">
                                <h2 class="small fw-bold text-uppercase text-muted border-bottom pb-2 mb-0">Dati Genitori e Recapiti</h2>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="nome_padre" class="form-label fw-semibold small mb-1">Nome Padre</label>
                                <input type="text" id="nome_padre" name="nome_padre" value="{{ old('nome_padre', $bambino->nome_padre) }}" class="form-control">
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="telefono_padre" class="form-label fw-semibold small mb-1">Telefono Padre</label>
                                <input type="tel" id="telefono_padre" name="telefono_padre" value="{{ old('telefono_padre', $bambino->telefono_padre) }}" class="form-control">
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="nome_madre" class="form-label fw-semibold small mb-1">Nome Madre</label>
                                <input type="text" id="nome_madre" name="nome_madre" value="{{ old('nome_madre', $bambino->nome_madre) }}" class="form-control">
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="telefono_madre" class="form-label fw-semibold small mb-1">Telefono Madre</label>
                                <input type="tel" id="telefono_madre" name="telefono_madre" value="{{ old('telefono_madre', $bambino->telefono_madre) }}" class="form-control">
                            </div>

                            <div class="col-12">
                                <label for="email_genitori" class="form-label fw-semibold small mb-1">Email Famiglia</label>
                                <input type="email" id="email_genitori" name="email_genitori" value="{{ old('email_genitori', $bambino->email_genitori) }}" class="form-control @error('email_genitori') is-invalid @enderror">
                                @error('email_genitori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 pt-2">
                                <h2 class="small fw-bold text-uppercase text-muted border-bottom pb-2 mb-0">Dati ISEE (Bonus INPS / Nidi Gratis Toscana)</h2>
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="isee_valore" class="form-label fw-semibold small mb-1">Valore ISEE Minorenni (&euro;)</label>
                                <div class="input-group">
                                    <span class="input-group-text">&euro;</span>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="isee_valore"
                                        name="isee_valore"
                                        value="{{ old('isee_valore', $bambino->isee_valore) }}"
                                        class="form-control @error('isee_valore') is-invalid @enderror"
                                    >
                                </div>
                                @error('isee_valore')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="isee_protocollo" class="form-label fw-semibold small mb-1">Protocollo DSU / ISEE</label>
                                <input
                                    type="text"
                                    id="isee_protocollo"
                                    name="isee_protocollo"
                                    value="{{ old('isee_protocollo', $bambino->isee_protocollo) }}"
                                    class="form-control font-monospace @error('isee_protocollo') is-invalid @enderror"
                                >
                                @error('isee_protocollo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="isee_scadenza" class="form-label fw-semibold small mb-1">Scadenza Attestazione</label>
                                <input
                                    type="date"
                                    id="isee_scadenza"
                                    name="isee_scadenza"
                                    value="{{ old('isee_scadenza', $bambino->isee_scadenza?->format('Y-m-d')) }}"
                                    class="form-control @error('isee_scadenza') is-invalid @enderror"
                                >
                                @error('isee_scadenza')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-grid gap-2 d-sm-flex justify-content-sm-end">
                            <a href="{{ route('bambini.show', $bambino) }}" class="btn btn-outline-secondary py-2 py-sm-1 px-3">Annulla</a>
                            <button type="submit" class="btn btn-primary py-2 py-sm-1 px-4">Aggiorna Scheda</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>
