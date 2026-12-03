<x-famiglia-layout title="Recupero Password - Area Famiglie">
    <div class="row justify-content-center align-items-center py-3 py-md-5">
        <div class="col-12 col-sm-10 col-md-7 col-lg-6">
            <div class="mb-3">
                <a href="{{ route('famiglia.login') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Torna all'accesso
                </a>
            </div>

            <div class="card border shadow-sm">
                <div class="card-header bg-body-tertiary py-3">
                    <h1 class="h5 fw-bold mb-0">Recupero Password</h1>
                </div>

                <div class="card-body p-4">
                    @if ($bambino === null)
                        <p class="text-muted small mb-3">
                            Inserisci il codice fiscale del bambino per visualizzare la domanda di sicurezza impostata al primo accesso.
                        </p>

                        <form action="{{ route('famiglia.recupero.cerca') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="codice_fiscale" class="form-label fw-semibold small mb-1">Codice Fiscale del bambino</label>
                                <input
                                    type="text"
                                    id="codice_fiscale"
                                    name="codice_fiscale"
                                    value="{{ old('codice_fiscale', $codiceFiscale) }}"
                                    class="form-control text-uppercase font-monospace @error('codice_fiscale') is-invalid @enderror"
                                    placeholder="Es. RSSLNR24P07H501K"
                                    required
                                >
                                @error('codice_fiscale')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary py-2 fw-semibold">Continua</button>
                            </div>
                        </form>
                    @else
                        <div class="p-3 bg-body-tertiary border rounded-2 mb-3">
                            <div class="small text-uppercase text-muted fw-semibold">Domanda di sicurezza</div>
                            <div class="fw-semibold mt-1">{{ $bambino->famiglia_domanda_segreta }}</div>
                        </div>

                        <form action="{{ route('famiglia.recupero.reset') }}" method="POST" novalidate>
                            @csrf
                            <input type="hidden" name="codice_fiscale" value="{{ $codiceFiscale }}">

                            <div class="mb-3">
                                <label for="risposta_segreta" class="form-label fw-semibold small mb-1">Risposta segreta</label>
                                <input
                                    type="text"
                                    id="risposta_segreta"
                                    name="risposta_segreta"
                                    class="form-control @error('risposta_segreta') is-invalid @enderror"
                                    placeholder="Inserisci la tua risposta"
                                    required
                                >
                                @error('risposta_segreta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold small mb-1">Nuova Password</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Almeno 6 caratteri"
                                    autocomplete="new-password"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold small mb-1">Conferma Nuova Password</label>
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ripeti la nuova password"
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary py-2 fw-semibold">Imposta Nuova Password</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-famiglia-layout>
