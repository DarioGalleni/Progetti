<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    // ── Pubblica ─────────────────────────────────────────────────────────────

    public function home()
    {
        $films = Film::where('attivo', true)
            ->withCount('screenings')
            ->orderBy('titolo')
            ->get();

        return view('home', compact('films'));
    }

    public function show(Film $film)
    {
        $screenings = $film->screenings()
            ->where('data_ora', '>=', now())
            ->orderBy('data_ora')
            ->get();

        return view('films.show', compact('film', 'screenings'));
    }

    // ── Admin CRUD ───────────────────────────────────────────────────────────

    public function index()
    {
        $films = Film::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.films.index', compact('films'));
    }

    public function create()
    {
        return view('admin.films.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titolo'      => 'required|string|max:255',
            'descrizione' => 'required|string',
            'genere'      => 'required|string|max:100',
            'durata'      => 'required|integer|min:1|max:600',
            'regista'     => 'required|string|max:255',
            'anno'        => 'nullable|string|size:4',
            'voto'        => 'nullable|numeric|min:0|max:10',
            'locandina'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'attivo'      => 'boolean',
        ]);

        if ($request->hasFile('locandina')) {
            $validated['locandina'] = $request->file('locandina')
                ->store('', config('filesystems.default'));
        }

        $validated['attivo'] = $request->boolean('attivo');

        Film::create($validated);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film "' . $validated['titolo'] . '" creato con successo!');
    }

    public function edit(Film $film)
    {
        return view('admin.films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'titolo'      => 'required|string|max:255',
            'descrizione' => 'required|string',
            'genere'      => 'required|string|max:100',
            'durata'      => 'required|integer|min:1|max:600',
            'regista'     => 'required|string|max:255',
            'anno'        => 'nullable|string|size:4',
            'voto'        => 'nullable|numeric|min:0|max:10',
            'locandina'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'attivo'      => 'boolean',
        ]);

        if ($request->hasFile('locandina')) {
            // Elimina la vecchia locandina
            if ($film->locandina) {
                Storage::disk(config('filesystems.default'))->delete($film->locandina);
            }
            $validated['locandina'] = $request->file('locandina')
                ->store('', config('filesystems.default'));
        }

        $validated['attivo'] = $request->boolean('attivo');

        $film->update($validated);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film aggiornato con successo!');
    }

    public function destroy(Film $film)
    {
        if ($film->locandina) {
            Storage::disk(config('filesystems.default'))->delete($film->locandina);
        }

        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', 'Film eliminato.');
    }
}
