<x-famiglia-layout :title="'Storico - ' . $bambino->nome . ' ' . $bambino->cognome" :bambino="$bambino">
    <div class="mb-3">
        <h1 class="h4 fw-bold mb-0">Storico</h1>
        <p class="text-muted small mb-0">Anno Educativo 2026/2027 &bull; {{ $bambino->nome }} {{ $bambino->cognome }}</p>
    </div>

    <!-- Selettore Sezione Storico -->
    <ul class="nav nav-pills nav-fill bg-white border rounded-2 p-1 mb-3 shadow-sm">
        <li class="nav-item">
            <a class="nav-link py-2 small fw-semibold {{ $sezioneAttiva === 'presenze' ? 'active bg-primary text-white' : 'text-secondary' }}" href="{{ route('famiglia.storico', ['tab' => 'presenze']) }}">
                Presenze
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-2 small fw-semibold {{ $sezioneAttiva === 'pasti' ? 'active bg-primary text-white' : 'text-secondary' }}" href="{{ route('famiglia.storico', ['tab' => 'pasti']) }}">
                Pasti
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link py-2 small fw-semibold {{ $sezioneAttiva === 'sonno' ? 'active bg-primary text-white' : 'text-secondary' }}" href="{{ route('famiglia.storico', ['tab' => 'sonno']) }}">
                Sonno
            </a>
        </li>
    </ul>

    @if ($sezioneAttiva === 'presenze')
        <div class="d-flex flex-wrap gap-3 small text-muted mb-2 px-1">
            <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-green"></span> Presente</span>
            <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-red"></span> Assente</span>
            <span class="d-inline-flex align-items-center gap-1"><span class="nido-dot nido-dot-black"></span> Chiuso</span>
        </div>

        <div class="accordion shadow-sm" id="accordionFamigliaPresenze">
            @foreach ($mesiStorico as $indice => $mese)
                @php
                    $collapseId = 'famPresenze-' . $mese['chiave'];
                    $aperto = $mese['is_mese_corrente'] || ($indice === 0 && ! collect($mesiStorico)->contains('is_mese_corrente', true));
                @endphp
                <div class="accordion-item border">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $aperto ? '' : 'collapsed' }} py-2 px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $aperto ? 'true' : 'false' }}">
                            <div class="d-flex flex-wrap justify-content-between align-items-center w-100 me-3 gap-2">
                                <span>{{ $mese['titolo'] }}</span>
                                <span class="small fw-normal text-muted">
                                    {{ $mese['totale_presenti'] }} P &bull; {{ $mese['totale_assenti'] }} A
                                </span>
                            </div>
                        </button>
                    </h2>
                    <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $aperto ? 'show' : '' }}" data-bs-parent="#accordionFamigliaPresenze">
                        <div class="accordion-body p-2 p-md-3">
                            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-2">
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
    @elseif ($sezioneAttiva === 'pasti')
        <div class="accordion shadow-sm" id="accordionFamigliaPasti">
            @foreach ($mesiStorico as $indice => $mese)
                @php
                    $collapseId = 'famPasti-' . $mese['chiave'];
                    $aperto = $mese['is_mese_corrente'] || ($indice === 0 && ! collect($mesiStorico)->contains('is_mese_corrente', true));
                    $pastiMese = collect($mese['giorni'])->filter(fn ($g) => $g['pasto'] !== null)->reverse();
                @endphp
                <div class="accordion-item border">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $aperto ? '' : 'collapsed' }} py-2 px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $aperto ? 'true' : 'false' }}">
                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                <span>{{ $mese['titolo'] }}</span>
                                <span class="small fw-normal text-muted">{{ $pastiMese->count() }} pasti</span>
                            </div>
                        </button>
                    </h2>
                    <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $aperto ? 'show' : '' }}" data-bs-parent="#accordionFamigliaPasti">
                        <div class="accordion-body p-0">
                            @if ($pastiMese->isEmpty())
                                <div class="text-muted small text-center py-3">Nessun pasto registrato per questo mese.</div>
                            @else
                                <div class="list-group list-group-flush">
                                    @foreach ($pastiMese as $giornoPasto)
                                        <div class="list-group-item px-3 py-2 small">
                                            <div class="fw-semibold text-dark mb-1">
                                                {{ \Illuminate\Support\Carbon::parse($giornoPasto['data'])->format('d/m/Y') }} ({{ $giornoPasto['nome_giorno'] }})
                                            </div>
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
    @else
        <div class="accordion shadow-sm" id="accordionFamigliaSonno">
            @foreach ($mesiStorico as $indice => $mese)
                @php
                    $collapseId = 'famSonno-' . $mese['chiave'];
                    $aperto = $mese['is_mese_corrente'] || ($indice === 0 && ! collect($mesiStorico)->contains('is_mese_corrente', true));
                    $sonniMese = collect($mese['giorni'])->filter(fn ($g) => $g['sonno'] !== null)->reverse();
                @endphp
                <div class="accordion-item border">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $aperto ? '' : 'collapsed' }} py-2 px-3 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $aperto ? 'true' : 'false' }}">
                            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                <span>{{ $mese['titolo'] }}</span>
                                <span class="small fw-normal text-muted">{{ $sonniMese->count() }} registrazioni</span>
                            </div>
                        </button>
                    </h2>
                    <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $aperto ? 'show' : '' }}" data-bs-parent="#accordionFamigliaSonno">
                        <div class="accordion-body p-0">
                            @if ($sonniMese->isEmpty())
                                <div class="text-muted small text-center py-3">Nessuna registrazione di sonno per questo mese.</div>
                            @else
                                <div class="list-group list-group-flush">
                                    @foreach ($sonniMese as $giornoSonno)
                                        <div class="list-group-item px-3 py-2 small">
                                            <div class="fw-semibold text-dark mb-1">
                                                {{ \Illuminate\Support\Carbon::parse($giornoSonno['data'])->format('d/m/Y') }} ({{ $giornoSonno['nome_giorno'] }})
                                            </div>
                                            <div class="d-flex flex-wrap gap-3">
                                                <span><span class="text-muted">Mattina:</span> {{ $giornoSonno['sonno']->ore_mattina ?? '—' }}</span>
                                                <span><span class="text-muted">Pomeriggio:</span> {{ $giornoSonno['sonno']->ore_pomeriggio ?? '—' }}</span>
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
    @endif
</x-famiglia-layout>
