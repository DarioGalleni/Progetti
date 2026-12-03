<?php

namespace App\Http\Controllers;

use App\Models\Bambino;
use App\Models\GiornoChiusura;
use App\Models\Presenza;
use App\Support\CalendarioNido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PresenzaController extends Controller
{
    public function index(): View
    {
        $oggi = now();
        $oggiStr = $oggi->toDateString();

        $bambini = Bambino::query()
            ->select(['id', 'nome', 'cognome', 'data_di_nascita'])
            ->with([
                'presenze' => static fn ($query) => $query
                    ->select(['id', 'bambino_id', 'data', 'stato'])
                    ->whereBetween('data', [$oggiStr, $oggiStr.' 23:59:59']),
            ])
            ->orderBy('cognome')
            ->orderBy('nome')
            ->get();

        $presenzeOggiPerBambino = [];
        foreach ($bambini as $bambino) {
            $presenzeOggiPerBambino[$bambino->id] = $bambino->presenze->first()?->stato;
        }

        return view('presenze.index', [
            'bambini' => $bambini,
            'oggi' => $oggi,
            'isOggiChiuso' => CalendarioNido::isGiornoChiusura($oggi),
            'motivoChiusuraOggi' => CalendarioNido::motivoChiusura($oggi),
            'presenzeOggiPerBambino' => $presenzeOggiPerBambino,
            'chiusureStraordinarieElenco' => GiornoChiusura::query()->select(['id', 'data', 'motivo'])->orderBy('data')->get(),
        ]);
    }

    public function updateToday(Request $request, Bambino $bambino): RedirectResponse
    {
        $oggi = now();
        if (CalendarioNido::isGiornoChiusura($oggi)) {
            $motivo = CalendarioNido::motivoChiusura($oggi) ?? 'Asilo chiuso';

            return back()->with(
                'error',
                "Struttura chiusa ({$motivo}): le presenze odierne non sono modificabili."
            );
        }

        $validated = $request->validate([
            'stato' => ['required', Rule::in(['presente', 'assente'])],
            'data' => ['nullable', 'date'],
        ]);

        $oggiStr = $oggi->toDateString();

        if (isset($validated['data']) && $validated['data'] !== $oggiStr) {
            return back()->withErrors([
                'data' => 'La presenza può essere aggiornata esclusivamente per la giornata odierna entro le 23:59.',
            ]);
        }

        // Range SARGable sull'indice unico (bambino_id, data)
        $presenza = Presenza::query()
            ->where('bambino_id', $bambino->id)
            ->whereBetween('data', [$oggiStr, $oggiStr.' 23:59:59'])
            ->first();

        if ($presenza !== null) {
            $presenza->update(['stato' => $validated['stato']]);
        } else {
            Presenza::query()->create([
                'bambino_id' => $bambino->id,
                'data' => $oggiStr,
                'stato' => $validated['stato'],
            ]);
        }

        $etichetta = $validated['stato'] === 'presente' ? 'Presente' : 'Assente';

        return back()->with(
            'success',
            "Presenza odierna ({$oggi->format('d/m/Y')}) aggiornata per {$bambino->nome} {$bambino->cognome}: {$etichetta}."
        );
    }

    public function storeChiusura(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'data' => [
                'required',
                'date',
                'after_or_equal:'.CalendarioNido::INIZIO_ANNO,
                'before_or_equal:'.CalendarioNido::FINE_ANNO,
                'unique:giorni_chiusura,data',
            ],
            'motivo' => ['required', 'string', 'max:150'],
        ], [
            'data.unique' => 'Questa data di chiusura è già presente in calendario.',
            'data.after_or_equal' => "La data non può precedere l'inizio dell'anno educativo (01/09/2026).",
            'data.before_or_equal' => "La data non può superare la fine dell'anno educativo (31/07/2027).",
        ]);

        $chiusura = GiornoChiusura::query()->create($validated);

        return back()->with(
            'success',
            "Chiusura del {$chiusura->data->format('d/m/Y')} ({$chiusura->motivo}) salvata."
        );
    }

    public function destroyChiusura(GiornoChiusura $giornoChiusura): RedirectResponse
    {
        $dataFormatted = $giornoChiusura->data->format('d/m/Y');
        $motivo = $giornoChiusura->motivo;
        $giornoChiusura->delete();

        return back()->with(
            'success',
            "Chiusura del {$dataFormatted} ({$motivo}) rimossa."
        );
    }
}
