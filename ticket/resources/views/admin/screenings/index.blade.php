<x-layout title="Admin – Proiezioni">

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-2 d-none d-md-block">
            <div class="admin-sidebar rounded-3">
                <div class="px-3 pb-2 mb-2" style="border-bottom:1px solid #2a2a2a;">
                    <small class="text-white-50" style="font-size:0.7rem;letter-spacing:1px;">PANNELLO ADMIN</small>
                </div>
                <a href="{{ route('admin.films.index') }}" class="nav-link">
                    <i class="bi bi-film me-2"></i>Film
                </a>
                <a href="{{ route('admin.screenings.index') }}" class="nav-link active">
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

        <div class="col-md-10">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold text-white mb-0">
                        <i class="bi bi-calendar3 me-2 text-primary"></i>Proiezioni
                    </h2>
                    <small class="text-white-50">{{ $screenings->total() }} proiezioni totali</small>
                </div>
                <a href="{{ route('admin.screenings.create') }}" class="btn btn-primary fw-bold">
                    <i class="bi bi-plus-circle me-2"></i>Nuova Proiezione
                </a>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <table class="table admin-table mb-0">
                        <thead>
                            <tr>
                                <th>Film</th>
                                <th>Data & Ora</th>
                                <th>Sala</th>
                                <th>Posti</th>
                                <th>Prenotati</th>
                                <th>Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($screenings as $s)
                            <tr>
                                <td>
                                    <div class="fw-bold text-white">{{ $s->film->titolo }}</div>
                                    <small class="text-white-50">{{ $s->film->genere }}</small>
                                </td>
                                <td>
                                    <div class="text-white">{{ $s->data_ora->format('d/m/Y') }}</div>
                                    <div class="text-primary fw-bold">{{ $s->data_ora->format('H:i') }}</div>
                                </td>
                                <td class="text-white-50">{{ $s->sala }}</td>
                                <td class="text-white">{{ $s->posti_totali }}</td>
                                <td>
                                    @php $count = $s->reservations()->count(); @endphp
                                    <span class="badge {{ $count == $s->posti_totali ? 'bg-danger' : ($count > $s->posti_totali * 0.8 ? 'bg-warning text-dark' : 'bg-success') }}">
                                        {{ $count }} / {{ $s->posti_totali }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('screenings.show', $s) }}"
                                            class="btn btn-sm btn-outline-secondary" title="Visualizza sala">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.screenings.destroy', $s) }}"
                                            method="POST"
                                            onsubmit="return confirm('Eliminare questa proiezione?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-white-50">
                                    <i class="bi bi-calendar-x d-block mb-2" style="font-size:2rem;"></i>
                                    Nessuna proiezione.
                                    <a href="{{ route('admin.screenings.create') }}" class="text-primary">Aggiungine una</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($screenings->hasPages())
                <div class="card-footer" style="background:#141414;border-top:1px solid #2a2a2a;">
                    {{ $screenings->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

</x-layout>
