<footer class="cinema-footer mt-5">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-md-4">
                <div class="footer-brand mb-1">
                    <i class="bi bi-camera-reels-fill me-1"></i>CinemaTicket
                </div>
                <p class="mb-0" style="font-size:0.85rem;">
                    La tua piattaforma per prenotare biglietti cinema online.
                </p>
            </div>
            <div class="col-md-4 text-md-center">
                <ul class="list-unstyled mb-0 d-flex justify-content-md-center gap-3 flex-wrap">
                    <li>
                        <a href="{{ route('home') }}" class="text-decoration-none"
                            style="color:rgba(255,255,255,0.5);font-size:0.85rem;">
                            <i class="bi bi-house me-1"></i>Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.films.index') }}" class="text-decoration-none"
                            style="color:rgba(255,255,255,0.5);font-size:0.85rem;">
                            <i class="bi bi-gear me-1"></i>Admin
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-4 text-md-end">
                <small style="color:rgba(255,255,255,0.3);">
                    © {{ date('Y') }} CinemaTicket. Tutti i diritti riservati.
                </small>
            </div>
        </div>
    </div>
</footer>
