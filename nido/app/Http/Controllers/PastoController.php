<?php

namespace App\Http\Controllers;

use App\Models\Pasto;
use App\Support\CalendarioNido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PastoController extends Controller
{
    /**
     * @var array<int, string>
     */
    public const PIATTI_PREDEFINITI = [
        'Pastina con crema di verdure',
        'Risotto alla zucca e parmigiano',
        'Passato di legumi con crostini',
        'Polpettine morbide di tacchino al vapore',
        'Merluzzo fresco con purè di patate',
        'Gnocchetti al pomodoro fresco e basilico',
    ];

    /**
     * @var array<int, string>
     */
    public const FRUTTA_PREDEFINITA = [
        'Mela grattugiata',
        'Pera a pezzetti morbidi',
        'Banana schiacciata',
        'Prugna dolce matura',
        'Macedonia mista di stagione',
        'Purea di pesca',
    ];

    public function index(): View
    {
        $oggi = now();
        $oggiStr = $oggi->toDateString();

        $pastoOggi = Pasto::query()
            ->select(['id', 'data', 'piatto', 'frutta', 'note'])
            ->whereBetween('data', [$oggiStr, $oggiStr.' 23:59:59'])
            ->first();

        return view('cibo.index', [
            'oggi' => $oggi,
            'isOggiChiuso' => CalendarioNido::isGiornoChiusura($oggi),
            'motivoChiusuraOggi' => CalendarioNido::motivoChiusura($oggi),
            'piattiPredefiniti' => self::PIATTI_PREDEFINITI,
            'fruttaPredefinita' => self::FRUTTA_PREDEFINITA,
            'pastoOggi' => $pastoOggi,
        ]);
    }

    public function updateToday(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'piatto_scelta' => ['nullable', 'string', 'max:255'],
            'piatto_manuale' => ['nullable', 'string', 'max:255'],
            'frutta_scelta' => ['nullable', 'string', 'max:255'],
            'frutta_manuale' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:500'],
            'data' => ['nullable', 'date'],
        ]);

        $oggiStr = now()->toDateString();

        if (isset($validated['data']) && $validated['data'] !== $oggiStr) {
            return back()->withErrors([
                'data' => 'Il pasto può essere aggiornato esclusivamente per la giornata odierna entro le 23:59.',
            ]);
        }

        $piattoFinale = trim((string) (($validated['piatto_manuale'] ?? null) ?: ($validated['piatto_scelta'] ?? null)));
        $fruttaFinale = trim((string) (($validated['frutta_manuale'] ?? null) ?: ($validated['frutta_scelta'] ?? null)));

        if ($piattoFinale === '') {
            return back()->withErrors([
                'piatto' => 'Seleziona o inserisci un piatto per il menu di oggi.',
            ]);
        }

        if ($fruttaFinale === '') {
            return back()->withErrors([
                'frutta' => 'Seleziona o inserisci la frutta per il menu di oggi.',
            ]);
        }

        $pasto = Pasto::query()
            ->whereBetween('data', [$oggiStr, $oggiStr.' 23:59:59'])
            ->first();

        $dati = [
            'piatto' => $piattoFinale,
            'frutta' => $fruttaFinale,
            'note' => $validated['note'] ?? null,
        ];

        if ($pasto !== null) {
            $pasto->update($dati);
        } else {
            Pasto::query()->create(array_merge([
                'data' => $oggiStr,
            ], $dati));
        }

        return back()->with(
            'success',
            "Menu odierno registrato per tutti i bambini: {$piattoFinale}, {$fruttaFinale}."
        );
    }
}
