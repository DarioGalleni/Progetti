<x-layout title="Admin – Gestione Film">

<div class="container-fluid py-4">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-md-2 d-none d-md-block">
            <div class="admin-sidebar rounded-3">
                <div class="px-3 pb-2 mb-2" style="border-bottom:1px solid #2a2a2a;">
                    <small class="text-white-50" style="font-size:0.7rem;letter-spacing:1px;">PANNELLO ADMIN</small>
                </div>
                <a href="{{ route('admin.films.index') }}"
                    class="nav-link {{ request()->routeIs('admin.films.*') ? 'active' : '' }}">
                    <i class="bi bi-film me-2"></i>Film
                </a>
                <a href="{{ route('admin.screenings.index') }}"
                    class="nav-link {{ request()->routeIs('admin.screenings.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar3 me-2"></i>Proiezioni
                </a>
                <a href="{{ route('admin.films.create') }}" class="nav-link">
                    <i class="bi bi-plus-circle me-2"></i>Nuovo Film
                </a>
                <a href="{{ route('admin.screenings.create') }}" class="nav-link">
                    <i class="bi bi-plus-circle me-2"></i>Nuova Proiezione
                </a>
                <hr style="border-color:#2a2a2a;margin:0.5rem 1rem;">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="bi bi-house me-2"></i>Sito Pubblico
                </a>
            </div>
        </div>

        {{-- Contenuto --}}
        <div class="col-md-10">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold text-white mb-0">
                        <i class="bi bi-film me-2 text-primary"></i>Gestione Film
                    </h2>
                    <small class="text-white-50">{{ $films->total() }} film nel database</small>
                </div>
                <a href="{{ route('admin.films.create') }}" class="btn btn-primary fw-bold">
                    <i class="bi bi-plus-circle me-2"></i>Aggiungi Film
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th style="width:60px;">Poster</th>
                                <th>Titolo</th>
                                <th>Genere</th>
                                <th>Durata</th>
                                <th>Anno</th>
                                <th>Voto</th>
                                <th>Stato</th>
                                <th style="width:130px;">Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($films as $film)
                            <tr>
                                <td>
                                    @if($film->locandina_url)
                                        <img src="{{ $film->locandina_url }}" alt=""
                                            style="width:40px;height:56px;object-fit:cover;border-radius:4px;">
                                    @else
                                        <div style="width:40px;height:56px;background:#2a2a2a;border-radius:4px;display:flex;align-items:center;justify-content:center;color:#555;">
                                            <i class="bi bi-camera-reels"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-white">{{ $film->titolo }}</div>
                                    <small class="text-white-50">{{ Str::limit($film->regista, 30) }}</small>
                                </td>
                                <td><span class="film-genre-badge">{{ $film->genere }}</span></td>
                                <td class="text-white-50">{{ $film->durata_formattata }}</td>
                                <td class="text-white-50">{{ $film->anno ?? '—' }}</td>
                                <td>
                                    @if($film->voto)
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-star-fill me-1"></i>{{ $film->voto }}
                                        </span>
                                    @else
                                        <span class="text-white-50">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($film->attivo)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>Attivo
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-pause-circle me-1"></i>Inattivo
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('films.show', $film) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Visualizza">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.films.edit', $film) }}"
                                            class="btn btn-sm btn-outline-primary" title="Modifica">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.films.destroy', $film) }}"
                                            method="POST"
                                            onsubmit="return confirm('Eliminare il film {{ addslashes($film->titolo) }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Elimina">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-white-50">
                                    <i class="bi bi-camera-reels d-block mb-2" style="font-size:2rem;"></i>
                                    Nessun film.
                                    <a href="{{ route('admin.films.create') }}" class="text-primary">Aggiungine uno</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($films->hasPages())
                <div class="card-footer" style="background:#141414;border-top:1px solid #2a2a2a;">
                    {{ $films->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

</x-layout>
