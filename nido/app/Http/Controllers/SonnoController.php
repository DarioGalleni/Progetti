<?php

namespace App\Http\Controllers;

use App\Models\Bambino;
use App\Models\Sonno;
use App\Support\CalendarioNido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SonnoController extends Controller
{
    public function index(): View
    {
        $oggi = now();
        $oggiStr = $oggi->toDateString();

        $bambini = Bambino::query()
            ->select(['id', 'nome', 'cognome', 'data_di_nascita'])
            ->with([
                'sonni' => static fn ($query) => $query
                    ->select(['id', 'bambino_id', 'data', 'ore_mattina', 'ore_pomeriggio', 'note'])
                    ->whereBetween('data', [$oggiStr, $oggiStr.' 23:59:59']),
            ])
            ->orderBy('cognome')
            ->orderBy('nome')
            ->get();

        $sonniOggi = [];
        foreach ($bambini as $bambino) {
            $sonniOggi[$bambino->id] = $bambino->sonni->first();
        }

        return view('sonno.index', [
            'bambini' => $bambini,
            'oggi' => $oggi,
            'isOggiChiuso' => CalendarioNido::isGiornoChiusura($oggi),
            'motivoChiusuraOggi' => CalendarioNido::motivoChiusura($oggi),
            'sonniOggi' => $sonniOggi,
        ]);
    }

    public function updateToday(Request $request, Bambino $bambino): RedirectResponse
    {
        $validated = $request->validate([
            'ore_mattina' => ['nullable', 'string', 'max:50'],
            'ore_pomeriggio' => ['nullable', 'string', 'max:50'],
            'note' => ['nullable', 'string', 'max:500'],
            'data' => ['nullable', 'date'],
        ]);

        $oggiStr = now()->toDateString();

        if (isset($validated['data']) && $validated['data'] !== $oggiStr) {
            return back()->withErrors([
                'data' => 'Le ore di sonno possono essere aggiornate esclusivamente per la giornata odierna entro le 23:59.',
            ]);
        }

        $mattina = trim((string) ($validated['ore_mattina'] ?? ''));
        $pomeriggio = trim((string) ($validated['ore_pomeriggio'] ?? ''));

        if ($mattina === '' && $pomeriggio === '') {
            return back()->withErrors([
                'ore' => "Inserisci almeno la durata del riposo mattutino o pomeridiano per {$bambino->nome}.",
            ]);
        }

        $sonno = Sonno::query()
            ->where('bambino_id', $bambino->id)
            ->whereBetween('data', [$oggiStr, $oggiStr.' 23:59:59'])
            ->first();

        $dati = [
            'ore_mattina' => $mattina ?: null,
            'ore_pomeriggio' => $pomeriggio ?: null,
            'note' => $validated['note'] ?? null,
        ];

        if ($sonno !== null) {
            $sonno->update($dati);
        } else {
            Sonno::query()->create(array_merge([
                'bambino_id' => $bambino->id,
                'data' => $oggiStr,
            ], $dati));
        }

        $dettagli = array_filter([
            $mattina !== '' ? "Mattina: {$mattina}" : null,
            $pomeriggio !== '' ? "Pomeriggio: {$pomeriggio}" : null,
        ]);

        return back()->with(
            'success',
            "Riposo odierno registrato per {$bambino->nome} {$bambino->cognome} (".implode(', ', $dettagli).').'
        );
    }
}
