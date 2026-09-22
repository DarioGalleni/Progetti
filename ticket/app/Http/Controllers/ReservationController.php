<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Screening;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request, Screening $screening)
    {
        $validated = $request->validate([
            'numero_posto' => 'required|integer|min:1|max:' . $screening->posti_totali,
            'nome_cliente' => 'required|string|max:255',
            'email_cliente' => 'required|email|max:255',
        ]);

        // Controlla che il posto non sia già occupato
        $occupato = Reservation::where('screening_id', $screening->id)
            ->where('numero_posto', $validated['numero_posto'])
            ->exists();

        if ($occupato) {
            return back()->with('error', 'Il posto ' . $validated['numero_posto'] . ' è già occupato. Seleziona un altro posto.');
        }

        $reservation = Reservation::create([
            'screening_id'        => $screening->id,
            'numero_posto'        => $validated['numero_posto'],
            'nome_cliente'        => $validated['nome_cliente'],
            'email_cliente'       => $validated['email_cliente'],
            'codice_prenotazione' => Reservation::generaCodice(),
        ]);

        return redirect()->route('reservations.confirm', $reservation)
            ->with('success', 'Prenotazione confermata!');
    }

    public function confirm(Reservation $reservation)
    {
        $reservation->load('screening.film');
        return view('reservations.confirm', compact('reservation'));
    }
}
