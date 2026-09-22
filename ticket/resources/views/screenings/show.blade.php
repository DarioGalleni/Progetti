<x-layout title="Seleziona il posto">

<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background:transparent;">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-primary text-decoration-none">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('films.show', $screening->film) }}" class="text-primary text-decoration-none">
                    {{ $screening->film->titolo }}
                </a>
            </li>
            <li class="breadcrumb-item active text-white-50">Seleziona posto</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Info proiezione --}}
        <div class="col-12">
            <div class="card mb-2">
                <div class="card-body py-3">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            @if($screening->film->locandina_url)
                                <img src="{{ $screening->film->locandina_url }}" alt=""
                                    style="height:70px;width:50px;object-fit:cover;border-radius:6px;">
                            @endif
                        </div>
                        <div class="col">
                            <h5 class="fw-bold text-white mb-0">{{ $screening->film->titolo }}</h5>
                            <div class="text-white-50 small mt-1">
                                <i class="bi bi-calendar me-1"></i>
                                {{ $screening->data_ora->translatedFormat('l d F Y') }}
                                &nbsp;|&nbsp;
                                <i class="bi bi-clock me-1"></i>{{ $screening->data_ora->format('H:i') }}
                                &nbsp;|&nbsp;
                                <i class="bi bi-door-open me-1"></i>{{ $screening->sala }}
                                &nbsp;|&nbsp;
                                <i class="bi bi-stopwatch me-1"></i>{{ $screening->film->durata_formattata }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <span class="badge bg-success rounded-pill px-3 py-2">
                                <i class="bi bi-person-check me-1"></i>{{ $screening->posti_disponibili }} posti liberi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sala Cinema --}}
        <div class="col-lg-8">
            <div class="cinema-hall">
                <div class="screen"></div>

                {{-- Griglia 10x10 posti --}}
                <div class="seats-grid" id="seatsGrid">
                    @php $occupati = $postiOccupati; @endphp
                    @for($i = 1; $i <= 100; $i++)
                        @php
                            $riga    = intdiv($i - 1, 10);
                            $col     = (($i - 1) % 10) + 1;
                            $lettera = chr(65 + $riga);
                            $taken   = in_array($i, $occupati);
                        @endphp
                        <button
                            type="button"
                            class="seat {{ $taken ? 'seat-taken' : 'seat-free' }}"
                            data-seat="{{ $i }}"
                            data-label="{{ $lettera }}{{ $col }}"
                            {{ $taken ? 'disabled' : '' }}
                            title="{{ $taken ? 'Occupato' : 'Posto ' . $lettera . $col }}"
                        >{{ $lettera }}{{ $col }}</button>
                    @endfor
                </div>

                {{-- Legenda --}}
                <div class="seat-legend mt-3">
                    <div class="legend-item free">
                        <div class="legend-box"></div>
                        <span>Libero</span>
                    </div>
                    <div class="legend-item taken">
                        <div class="legend-box"></div>
                        <span>Occupato</span>
                    </div>
                    <div class="legend-item selected">
                        <div class="legend-box"></div>
                        <span>Selezionato</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pannello prenotazione --}}
        <div class="col-lg-4">
            <div class="card sticky-top" style="top:80px;">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-ticket-perforated me-2 text-primary"></i>Prenotazione
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3 p-3 rounded-2 text-center"
                        style="background:#222;border:1px dashed #333;"
                        id="selectedSeatDisplay">
                        <div class="text-white-50 small mb-1">Posto selezionato</div>
                        <div id="seatLabel" class="fw-bold text-white" style="font-size:1.5rem;">—</div>
                        <div id="seatNum" class="text-white-50 small">Clicca un posto nella sala</div>
                    </div>

                    <form id="bookingForm"
                        action="{{ route('reservations.store', $screening) }}"
                        method="POST">
                        @csrf
                        <input type="hidden" name="numero_posto" id="numeroPosto" value="">

                        <div class="mb-3">
                            <label for="nome_cliente" class="form-label">
                                <i class="bi bi-person me-1"></i>Nome e Cognome *
                            </label>
                            <input type="text" class="form-control" id="nome_cliente"
                                name="nome_cliente" placeholder="Mario Rossi"
                                required value="{{ old('nome_cliente') }}">
                        </div>

                        <div class="mb-4">
                            <label for="email_cliente" class="form-label">
                                <i class="bi bi-envelope me-1"></i>Email *
                            </label>
                            <input type="email" class="form-control" id="email_cliente"
                                name="email_cliente" placeholder="mario@email.it"
                                required value="{{ old('email_cliente') }}">
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold"
                            id="bookBtn" disabled>
                            <i class="bi bi-ticket-perforated me-2"></i>Conferma Prenotazione
                        </button>
                        <p class="text-white-50 small text-center mt-2 mb-0">
                            <i class="bi bi-shield-check me-1"></i>Nessun pagamento richiesto
                        </p>
                    </form>

                    @if($errors->any())
                        <div class="alert alert-danger mt-3">
                            @foreach($errors->all() as $error)
                                <div><i class="bi bi-exclamation-circle me-1"></i>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@pushonce('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const seats     = document.querySelectorAll('.seat-free');
    const seatLabel = document.getElementById('seatLabel');
    const seatNum   = document.getElementById('seatNum');
    const input     = document.getElementById('numeroPosto');
    const bookBtn   = document.getElementById('bookBtn');
    let selectedSeat = null;

    seats.forEach(function (seat) {
        seat.addEventListener('click', function () {
            if (selectedSeat) {
                selectedSeat.classList.remove('seat-selected');
                selectedSeat.classList.add('seat-free');
            }
            seat.classList.remove('seat-free');
            seat.classList.add('seat-selected');
            selectedSeat = seat;

            const num   = seat.dataset.seat;
            const label = seat.dataset.label;
            seatLabel.textContent = label;
            seatNum.textContent   = 'Posto numero ' + num;
            input.value           = num;
            bookBtn.disabled      = false;
        });
    });

    document.getElementById('bookingForm').addEventListener('submit', function (e) {
        if (!input.value) {
            e.preventDefault();
            alert('Seleziona prima un posto nella sala!');
        }
    });
});
</script>
@endpushonce

</x-layout>
