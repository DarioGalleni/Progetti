<x-famiglia-layout title="Primo Accesso Famiglie - Piccolo Mondo">
    <div class="row justify-content-center align-items-center py-3 py-md-5">
        <div class="col-12 col-sm-10 col-md-7 col-lg-6">
            <div class="text-center mb-4">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white fw-bold mb-2" style="width: 46px; height: 46px;">PM</span>
                <h1 class="h4 fw-bold mb-1">Primo Accesso Famiglia</h1>
                <p class="text-muted small mb-0">Inserisci il codice fiscale del bambino e imposta le credenziali di sicurezza.</p>
            </div>

            <div class="card border shadow-sm overflow-hidden">
                <img
                    src="{{ asset('images/nido-aula.jpg') }}"
                    alt="Asilo Nido Piccolo Mondo"
                    class="card-img-top object-fit-cover"
                    style="height: 140px;"
                >
                <div class="card-header bg-white border-bottom p-2">
                    <ul class="nav nav-pills nav-fill gap-1">
                        <li class="nav-item">
                            <a class="nav-link text-secondary py-2 small fw-semibold" href="{{ route('famiglia.login') }}">
                                Accedi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active bg-primary text-white py-2 small fw-semibold" href="{{ route('famiglia.primo-accesso') }}">
                                Primo Accesso
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('famiglia.primo-accesso.submit') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="codice_fiscale" class="form-label fw-semibold small mb-1">Codice Fiscale del bambino</label>
                            <input
                                type="text"
                                id="codice_fiscale"
                                name="codice_fiscale"
                                value="{{ old('codice_fiscale', $codiceFiscalePrecompilato) }}"
                                class="form-control text-uppercase font-monospace @error('codice_fiscale') is-invalid @enderror"
                                placeholder="Es. RSSLNR24P07H501K"
                                required
                            >
                            @error('codice_fiscale')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small mb-1">Scegli una Password</label>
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

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold small mb-1">Conferma Password</label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ripeti la password scelta"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <hr class="my-3">

                        <div class="mb-3">
                            <label for="domanda_segreta" class="form-label fw-semibold small mb-1">Domanda di sicurezza (per recupero password)</label>
                            <select
                                id="domanda_segreta"
                                name="domanda_segreta"
                                class="form-select @error('domanda_segreta') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Seleziona una domanda segreta --</option>
                                @foreach ($domandeSegrete as $domanda)
                                    <option value="{{ $domanda }}" {{ old('domanda_segreta') === $domanda ? 'selected' : '' }}>
                                        {{ $domanda }}
                                    </option>
                                @endforeach
                            </select>
                            @error('domanda_segreta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="risposta_segreta" class="form-label fw-semibold small mb-1">Risposta alla domanda segreta</label>
                            <input
                                type="text"
                                id="risposta_segreta"
                                name="risposta_segreta"
                                value="{{ old('risposta_segreta') }}"
                                class="form-control @error('risposta_segreta') is-invalid @enderror"
                                placeholder="Inserisci una risposta facile da ricordare"
                                required
                            >
                            @error('risposta_segreta')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text small">Ti verrà richiesta in caso di smarrimento della password.</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold">
                                Attiva e Accedi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-famiglia-layout>
