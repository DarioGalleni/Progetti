<x-layout title="Home - Gestionale Asilo Nido">
    <div class="row justify-content-center py-2 py-md-3">
        <div class="col-12 col-md-9 col-lg-7">
            <div class="card border shadow-sm overflow-hidden">
                <img
                    src="{{ asset('images/nido-aula.jpg') }}"
                    alt="Spazio educativo Asilo Nido Piccolo Mondo"
                    class="card-img-top object-fit-cover"
                    style="height: 210px;"
                >

                <div class="card-body p-4 text-center">

                    <h1 class="h2 fw-bold mb-1">Ciao</h1>
                    <p class="fs-5 text-muted mb-4">
                        <i class="bi bi-calendar3 me-2 text-primary"></i>{{ now()->format('d/m/Y') }}
                    </p>

                    @if (isset($festeggiati) && $festeggiati->isNotEmpty())
                        <div class="alert bg-nido-sage border text-start mb-4">
                            <div class="fw-semibold small text-uppercase mb-2">
                                <i class="bi bi-calendar-event me-1 text-nido-terracotta"></i> Promemoria compleanno
                            </div>
                            <ul class="list-unstyled mb-0">
                                @foreach ($festeggiati as $bambino)
                                    @php
                                        $etaCompiuta = $bambino->data_di_nascita->diff(now())->y;
                                    @endphp
                                    <li class="py-1">
                                        Oggi <strong>{{ $bambino->nome }} {{ $bambino->cognome }}</strong> compie
                                        <span class="badge bg-nido-terracotta ms-1">
                                            {{ $etaCompiuta }} {{ $etaCompiuta === 1 ? 'anno' : 'anni' }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="alert alert-light border text-muted small d-flex align-items-center justify-content-center gap-2 mb-4 py-3">
                            <i class="bi bi-info-circle text-secondary"></i>
                            <span>Per oggi non sono presenti avvisi (compleanni o altre scadenze).</span>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-layout>
