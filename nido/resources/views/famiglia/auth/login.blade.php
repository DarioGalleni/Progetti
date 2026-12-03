<x-famiglia-layout title="Accesso Area Famiglie - Piccolo Mondo">
    <div class="row justify-content-center align-items-center py-3 py-md-5">
        <div class="col-12 col-sm-10 col-md-7 col-lg-6">
            <div class="text-center mb-4">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white fw-bold mb-2" style="width: 46px; height: 46px;">PM</span>
                <h1 class="h4 fw-bold mb-1">Area Famiglie</h1>
                <p class="text-muted small mb-0">Asilo Nido &ldquo;Piccolo Mondo&rdquo;</p>
            </div>

            <div class="card border shadow-sm overflow-hidden">
                <img
                    src="{{ asset('images/nido-aula.jpg') }}"
                    alt="Asilo Nido Piccolo Mondo"
                    class="card-img-top object-fit-cover"
                    style="height: 150px;"
                >
                <div class="card-header bg-white border-bottom p-2">
                    <ul class="nav nav-pills nav-fill gap-1">
                        <li class="nav-item">
                            <a class="nav-link active bg-primary text-white py-2 small fw-semibold" href="{{ route('famiglia.login') }}">
                                Accedi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-secondary py-2 small fw-semibold" href="{{ route('famiglia.primo-accesso') }}">
                                Primo Accesso
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('famiglia.login.submit') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="codice_fiscale" class="form-label fw-semibold small mb-1">Codice Fiscale del bambino</label>
                            <input
                                type="text"
                                id="codice_fiscale"
                                name="codice_fiscale"
                                value="{{ old('codice_fiscale') }}"
                                class="form-control text-uppercase font-monospace @error('codice_fiscale') is-invalid @enderror"
                                placeholder="Es. RSSLNR24P07H501K"
                                autocomplete="username"
                                required
                            >
                            @error('codice_fiscale')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-semibold small mb-0">Password</label>
                                <a href="{{ route('famiglia.recupero') }}" class="small text-decoration-none">Password dimenticata?</a>
                            </div>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Inserisci la tua password"
                                autocomplete="current-password"
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold">
                                Accedi al Portale
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small text-muted">
                        È il tuo primo accesso?
                        <a href="{{ route('famiglia.primo-accesso') }}" class="fw-semibold text-dark text-decoration-none">
                            Attiva subito il profilo famiglia
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-famiglia-layout>
