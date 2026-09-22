<x-layout title="Admin – Nuova Proiezione">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.screenings.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Indietro
                </a>
                <h2 class="fw-bold text-white mb-0">
                    <i class="bi bi-calendar-plus me-2 text-primary"></i>Nuova Proiezione
                </h2>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('admin.screenings.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="film_id" class="form-label">Film *</label>
                            <select class="form-select @error('film_id') is-invalid @enderror"
                                id="film_id" name="film_id" required>
                                <option value="">Seleziona film...</option>
                                @foreach($films as $film)
                                    <option value="{{ $film->id }}"
                                        {{ old('film_id') == $film->id ? 'selected' : '' }}>
                                        {{ $film->titolo }} ({{ $film->anno }})
                                    </option>
                                @endforeach
                            </select>
                            @error('film_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="data_ora" class="form-label">
                                <i class="bi bi-calendar me-1"></i>Data e Ora *
                            </label>
                            <input type="datetime-local"
                                class="form-control @error('data_ora') is-invalid @enderror"
                                id="data_ora" name="data_ora"
                                value="{{ old('data_ora') }}"
                                min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                                required>
                            @error('data_ora')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="sala" class="form-label">
                                <i class="bi bi-door-open me-1"></i>Sala *
                            </label>
                            <select class="form-select @error('sala') is-invalid @enderror"
                                id="sala" name="sala" required>
                                @foreach(['Sala 1','Sala 2','Sala 3','Sala VIP'] as $s)
                                    <option value="{{ $s }}"
                                        {{ old('sala') == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('sala')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="posti_totali" class="form-label">Posti Totali</label>
                            <input type="number"
                                class="form-control @error('posti_totali') is-invalid @enderror"
                                id="posti_totali" name="posti_totali"
                                value="{{ old('posti_totali', 100) }}" min="10" max="500">
                            <div class="form-text text-white-50">
                                <i class="bi bi-info-circle me-1"></i>Default: 100 posti (griglia 10×10)
                            </div>
                            @error('posti_totali')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-5 fw-bold">
                                <i class="bi bi-floppy me-2"></i>Salva Proiezione
                            </button>
                            <a href="{{ route('admin.screenings.index') }}"
                                class="btn btn-outline-secondary">Annulla</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</x-layout>
