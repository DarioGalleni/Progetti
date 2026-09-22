<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Screening;
use Illuminate\Http\Request;

class ScreeningController extends Controller
{
    public function show(Screening $screening)
    {
        $screening->load('film', 'reservations');
        $postiOccupati = $screening->posti_occupati;

        return view('screenings.show', compact('screening', 'postiOccupati'));
    }

    // Admin
    public function adminIndex()
    {
        $screenings = Screening::with('film')
            ->orderBy('data_ora', 'desc')
            ->paginate(15);

        return view('admin.screenings.index', compact('screenings'));
    }

    public function adminCreate()
    {
        $films = Film::where('attivo', true)->orderBy('titolo')->get();
        return view('admin.screenings.create', compact('films'));
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'film_id'      => 'required|exists:films,id',
            'data_ora'     => 'required|date|after:now',
            'sala'         => 'required|string|max:50',
            'posti_totali' => 'integer|min:10|max:500',
        ]);

        $validated['posti_totali'] = $validated['posti_totali'] ?? 100;

        Screening::create($validated);

        return redirect()->route('admin.screenings.index')
            ->with('success', 'Proiezione aggiunta con successo!');
    }

    public function adminDestroy(Screening $screening)
    {
        $screening->delete();
        return redirect()->route('admin.screenings.index')
            ->with('success', 'Proiezione eliminata.');
    }
}
