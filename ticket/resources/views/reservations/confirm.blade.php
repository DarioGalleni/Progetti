<x-layout title="Prenotazione Confermata">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="booking-confirm-card text-center">
                <div class="confirm-icon">
                    <i class="bi bi-patch-check-fill" style="color:#4caf50;font-size:3.5rem;"></i>
                </div>
                <h1 class="fw-bold text-white mb-1 mt-3">Prenotazione Confermata!</h1>
                <p class="text-white-50 mb-4">Il tuo biglietto è stato prenotato con successo.</p>

                <div class="mb-4">
                    <div class="text-white-50 small mb-2">CODICE PRENOTAZIONE</div>
                    <div class="booking-code">{{ $reservation->codice_prenotazione }}</div>
                    <div class="text-white-50 small mt-2">
                        <i class="bi bi-info-circle me-1"></i>Conserva questo codice, ti servirà all'ingresso
                    </div>
                </div>

                <hr style="border-color:#2a2a2a;">

                <div class="row g-3 text-start mb-4">
                    <div class="col-6">
                        <div class="p-3 rounded-2" style="background:#222;border:1px solid #333;">
                            <div class="text-white-50 small">
                                <i class="bi bi-camera-reels me-1"></i>Film
                            </div>
                            <div class="fw-bold text-white mt-1">
                                {{ $reservation->screening->film->titolo }}
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-2" style="background:#222;border:1px solid #333;">
                            <div class="text-white-50 small">
                                <i class="bi bi-calendar me-1"></i>Data & Ora
                            </div>
                            <div class="fw-bold text-white mt-1">
                                {{ $reservation->screening->data_ora->format('d/m/Y') }}<br>
                                <span class="text-primary">
                                    {{ $reservation->screening->data_ora->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-2" style="background:#222;border:1px solid #333;">
                            <div class="text-white-50 small">
                                <i class="bi bi-grid-3x3-gap me-1"></i>Posto
                            </div>
                            <div class="fw-bold text-primary mt-1" style="font-size:1.4rem;">
                                {{ $reservation->posto_lettera }}
                            </div>
                            <div class="text-white-50 small">(Posto {{ $reservation->numero_posto }})</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-2" style="background:#222;border:1px solid #333;">
                            <div class="text-white-50 small">
                                <i class="bi bi-door-open me-1"></i>Sala
                            </div>
                            <div class="fw-bold text-white mt-1">
                                {{ $reservation->screening->sala }}
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded-2" style="background:#222;border:1px solid #333;">
                            <div class="text-white-50 small">
                                <i class="bi bi-person me-1"></i>Intestatario
                            </div>
                            <div class="fw-bold text-white mt-1">{{ $reservation->nome_cliente }}</div>
                            <div class="text-white-50 small">{{ $reservation->email_cliente }}</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('home') }}" class="btn btn-outline-primary px-4">
                        <i class="bi bi-house me-2"></i>Torna alla Home
                    </a>
                    <a href="{{ route('films.show', $reservation->screening->film) }}"
                        class="btn btn-primary px-4">
                        <i class="bi bi-camera-reels me-2"></i>Altri film
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</x-layout>
