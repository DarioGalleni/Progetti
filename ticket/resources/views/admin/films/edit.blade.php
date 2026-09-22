<x-layout :title="'Admin – Modifica ' . $film->titolo">

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('admin.films.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Indietro
                </a>
                <h2 class="fw-bold text-white mb-0">
                    <i class="bi bi-pencil me-2 text-primary"></i>Modifica Film
                </h2>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    @if($film->locandina_url)
                    <div class="mb-4 d-flex align-items-center gap-4">
                        <img src="{{ $film->locandina_url }}" alt="{{ $film->titolo }}"
                            style="height:120px;width:85px;object-fit:cover;border-radius:8px;">
                        <div>
                            <div class="fw-bold text-white">{{ $film->titolo }}</div>
                            <small class="text-white-50">
                                <i class="bi bi-info-circle me-1"></i>
                                Locandina attuale – puoi sostituirla caricando una nuova immagine
                            </small>
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('admin.films.update', $film) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="titolo" class="form-label">Titolo *</label>
                                <input type="text"
                                    class="form-control @error('titolo') is-invalid @enderror"
                                    id="titolo" name="titolo"
                                    value="{{ old('titolo', $film->titolo) }}" required>
                                @error('titolo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="genere" class="form-label">Genere *</label>
                                <select class="form-select @error('genere') is-invalid @enderror"
                                    id="genere" name="genere" required>
                                    @foreach(['Azione','Avventura','Animazione','Commedia','Crime','Documentario','Dramma','Fantasy','Horror','Musical','Romantico','Sci-Fi','Thriller'] as $g)
                                        <option value="{{ $g }}"
                                            {{ old('genere', $film->genere) == $g ? 'selected' : '' }}>{{ $g }}</option>
                                    @endforeach
                                </select>
                                @error('genere')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label for="durata" class="form-label">Durata (min) *</label>
                                <input type="number"
                                    class="form-control @error('durata') is-invalid @enderror"
                                    id="durata" name="durata"
                                    value="{{ old('durata', $film->durata) }}" min="1" max="600" required>
                                @error('durata')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-3">
                                <label for="anno" class="form-label">Anno</label>
                                <input type="text"
                                    class="form-control @error('anno') is-invalid @enderror"
                                    id="anno" name="anno"
                                    value="{{ old('anno', $film->anno) }}" maxlength="4">
                                @error('anno')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-8">
                                <label for="regista" class="form-label">Regista *</label>
                                <input type="text"
                                    class="form-control @error('regista') is-invalid @enderror"
                                    id="regista" name="regista"
                                    value="{{ old('regista', $film->regista) }}" required>
                                @error('regista')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4">
                                <label for="voto" class="form-label">Voto (0–10)</label>
                                <input type="number"
                                    class="form-control @error('voto') is-invalid @enderror"
                                    id="voto" name="voto"
                                    value="{{ old('voto', $film->voto) }}" min="0" max="10" step="0.1">
                                @error('voto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="descrizione" class="form-label">Descrizione *</label>
                                <textarea class="form-control @error('descrizione') is-invalid @enderror"
                                    id="descrizione" name="descrizione" rows="4" required>{{ old('descrizione', $film->descrizione) }}</textarea>
                                @error('descrizione')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label for="locandina" class="form-label">
                                    <i class="bi bi-image me-1"></i>Nuova Locandina
                                    <small class="text-white-50">(lascia vuoto per mantenere l'attuale)</small>
                                </label>
                                <input type="file"
                                    class="form-control @error('locandina') is-invalid @enderror"
                                    id="locandina" name="locandina"
                                    accept="image/jpeg,image/png,image/webp">
                                @error('locandina')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox"
                                        id="attivo" name="attivo" value="1"
                                        {{ old('attivo', $film->attivo ? '1' : '0') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label text-white" for="attivo">
                                        Film attivo (visibile in home)
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 d-flex gap-3 pt-2">
                                <button type="submit" class="btn btn-primary px-5 fw-bold">
                                    <i class="bi bi-floppy me-2"></i>Aggiorna Film
                                </button>
                                <a href="{{ route('admin.films.index') }}"
                                    class="btn btn-outline-secondary px-4">Annulla</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</x-layout>
