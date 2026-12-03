<x-layout title="Elenco Bambini - Gestionale Asilo Nido">
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3 mb-md-4">
        <div>
            <h1 class="h4 fw-bold mb-0">Elenco Bambini</h1>
            <p class="text-muted small mb-0">Archivio iscritti &bull; Anno Educativo 2026/2027</p>
        </div>
        <div class="d-grid d-sm-block">
            <a href="{{ route('bambini.create') }}" class="btn btn-primary py-2 py-sm-1 px-3">
                <i class="bi bi-plus-lg me-1"></i> Nuova Iscrizione
            </a>
        </div>
    </div>

    <div class="card border shadow-sm">
        @if ($bambini->isEmpty())
            <div class="card-body p-4 p-md-5 text-center">
                <p class="text-muted mb-3">Nessun bambino registrato in archivio.</p>
                <a href="{{ route('bambini.create') }}" class="btn btn-dark">
                    <i class="bi bi-plus-lg me-1"></i> Iscrivi Bambino
                </a>
            </div>
        @else
            <!-- Desktop -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle text-center mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="text-center py-3" style="width: 72px;">Sigla</th>
                            <th class="text-center py-3">Nome</th>
                            <th class="text-center py-3">Cognome</th>
                            <th class="text-center py-3">Data di Nascita</th>
                            <th class="text-center py-3">Frequenza</th>
                            <th class="text-center py-3">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bambini as $bambino)
                            <tr>
                                <td class="text-center">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-nido-sage fw-bold" style="width: 38px; height: 38px; font-size: 0.85rem;">
                                        {{ strtoupper(substr($bambino->nome, 0, 1) . substr($bambino->cognome, 0, 1)) }}
                                    </span>
                                </td>
                                <td class="fw-semibold text-center">{{ $bambino->nome }}</td>
                                <td class="fw-semibold text-center">{{ $bambino->cognome }}</td>
                                <td class="text-center text-secondary">
                                    {{ $bambino->data_di_nascita->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge text-bg-light border text-dark fw-normal">
                                        {{ $bambino->frequenza === 'tempo_corto' ? 'Tempo Corto' : 'Tempo Lungo' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-2 justify-content-center">
                                        <a href="{{ route('bambini.show', $bambino) }}" class="btn btn-sm btn-outline-secondary">Dettagli</a>
                                        <a href="{{ route('bambini.edit', $bambino) }}" class="btn btn-sm btn-outline-secondary">Modifica</a>
                                        <form action="{{ route('bambini.destroy', $bambino) }}" method="POST" class="d-inline" onsubmit="return confirm('Confermi la rimozione della scheda di {{ addslashes($bambino->nome . ' ' . $bambino->cognome) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Elimina</button>
                                        </form>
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
                    <div class="list-group-item p-3">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-nido-sage fw-bold flex-shrink-0" style="width: 42px; height: 42px; font-size: 0.9rem;">
                                    {{ strtoupper(substr($bambino->nome, 0, 1) . substr($bambino->cognome, 0, 1)) }}
                                </span>
                                <div>
                                    <div class="fw-semibold">{{ $bambino->nome }} {{ $bambino->cognome }}</div>
                                    <div class="small text-muted">{{ $bambino->data_di_nascita->format('d/m/Y') }}</div>
                                </div>
                            </div>
                            <span class="badge text-bg-light border text-dark fw-normal">
                                {{ $bambino->frequenza === 'tempo_corto' ? 'Corto' : 'Lungo' }}
                            </span>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('bambini.show', $bambino) }}" class="btn btn-sm btn-outline-secondary flex-fill py-2">Dettagli</a>
                            <a href="{{ route('bambini.edit', $bambino) }}" class="btn btn-sm btn-outline-secondary flex-fill py-2">Modifica</a>
                            <form action="{{ route('bambini.destroy', $bambino) }}" method="POST" class="d-inline flex-fill" onsubmit="return confirm('Confermi la rimozione della scheda di {{ addslashes($bambino->nome . ' ' . $bambino->cognome) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100 py-2">Elimina</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
