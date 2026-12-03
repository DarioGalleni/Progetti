<?php

namespace App\Http\Controllers;

use App\Models\Bambino;
use App\Models\Pagamento;
use App\Support\CalendarioNido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PagamentoController extends Controller
{
    public function index(Request $request): View
    {
        $calendario = CalendarioNido::risolviMese($request->string('mese')->toString() ?: null);
        $meseSelezionato = $calendario['chiave'];

        // Carica solo i pagamenti del mese selezionato (sfruttando l'indice pagamenti_mese_idx)
        $bambini = Bambino::query()
            ->select(['id', 'nome', 'cognome', 'frequenza', 'retta_mensile'])
            ->with([
                'pagamenti' => static fn ($query) => $query
                    ->select(['id', 'bambino_id', 'mese_riferimento', 'titolo_mese', 'importo', 'data_pagamento', 'metodo_pagamento', 'note', 'ricevuta_disponibile'])
                    ->where('mese_riferimento', $meseSelezionato),
            ])
            ->orderBy('cognome')
            ->orderBy('nome')
            ->get();

        $pagamentiPerBambino = [];
        foreach ($bambini as $bambino) {
            $pagamentiPerBambino[$bambino->id] = $bambino->pagamenti->first();
        }

        $totaleIncassatoMese = collect($pagamentiPerBambino)
            ->filter()
            ->sum(fn (Pagamento $p): float => (float) $p->importo);

        $fineMeseRiferimento = Carbon::createFromFormat('Y-m', $meseSelezionato)->endOfMonth();

        return view('pagamenti.index', [
            'bambini' => $bambini,
            'mesiBase' => $calendario['mesi'],
            'meseSelezionato' => $meseSelezionato,
            'dettaglioMese' => $calendario['dettaglio'],
            'pagamentiPerBambino' => $pagamentiPerBambino,
            'totaleIncassatoMese' => $totaleIncassatoMese,
            'isMeseModificabile' => now()->lessThanOrEqualTo($fineMeseRiferimento),
            'fineMeseRiferimento' => $fineMeseRiferimento,
        ]);
    }

    public function storeOrUpdate(Request $request, Bambino $bambino): RedirectResponse
    {
        $validated = $request->validate([
            'mese_riferimento' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
            'titolo_mese' => ['nullable', 'string', 'max:50'],
            'importo' => ['required', 'numeric', 'min:0'],
            'data_pagamento' => ['required', 'date'],
            'metodo_pagamento' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $fineMese = Carbon::createFromFormat('Y-m', $validated['mese_riferimento'])->endOfMonth();
        if (now()->greaterThan($fineMese)) {
            return back()->with(
                'error',
                "Termine scaduto ({$fineMese->format('d/m/Y')}): il pagamento per {$validated['mese_riferimento']} non è più modificabile."
            );
        }

        if (empty($validated['titolo_mese'])) {
            $trovato = collect(CalendarioNido::elencoMesi())->firstWhere('chiave', $validated['mese_riferimento']);
            $validated['titolo_mese'] = $trovato ? $trovato['titolo'] : $validated['mese_riferimento'];
        }

        // Scrittura atomica in una singola query SQL (INSERT ... ON DUPLICATE KEY UPDATE)
        Pagamento::query()->upsert(
            [
                [
                    'bambino_id' => $bambino->id,
                    'mese_riferimento' => $validated['mese_riferimento'],
                    'titolo_mese' => $validated['titolo_mese'],
                    'importo' => $validated['importo'],
                    'data_pagamento' => $validated['data_pagamento'],
                    'metodo_pagamento' => $validated['metodo_pagamento'] ?? null,
                    'note' => $validated['note'] ?? null,
                ],
            ],
            ['bambino_id', 'mese_riferimento'],
            ['titolo_mese', 'importo', 'data_pagamento', 'metodo_pagamento', 'note', 'updated_at']
        );

        return back()->with(
            'success',
            "Pagamento {$validated['titolo_mese']} registrato per {$bambino->nome} {$bambino->cognome} (€ ".number_format((float) $validated['importo'], 2, ',', '.').').'
        );
    }

    public function destroy(Pagamento $pagamento): RedirectResponse
    {
        $fineMese = Carbon::createFromFormat('Y-m', $pagamento->mese_riferimento)->endOfMonth();
        if (now()->greaterThan($fineMese)) {
            return back()->with(
                'error',
                "Termine scaduto ({$fineMese->format('d/m/Y')}): il pagamento per {$pagamento->titolo_mese} non può essere annullato."
            );
        }

        $bambinoNome = $pagamento->bambino ? " per {$pagamento->bambino->nome} {$pagamento->bambino->cognome}" : '';
        $titoloMese = $pagamento->titolo_mese ?? $pagamento->mese_riferimento;
        $pagamento->delete();

        return back()->with(
            'success',
            "Pagamento di {$titoloMese}{$bambinoNome} annullato."
        );
    }

    public function toggleRicevuta(Pagamento $pagamento): RedirectResponse
    {
        $nuovoStato = ! $pagamento->ricevuta_disponibile;
        $pagamento->update(['ricevuta_disponibile' => $nuovoStato]);

        $bambinoNome = $pagamento->bambino ? " ({$pagamento->bambino->nome} {$pagamento->bambino->cognome})" : '';
        $statoLabel = $nuovoStato ? 'resa disponibile alla famiglia' : 'rimossa dall\'Area Famiglie';

        return back()->with(
            'success',
            "Ricevuta di {$pagamento->titolo_mese}{$bambinoNome} {$statoLabel}."
        );
    }

    public function ricevuta(Pagamento $pagamento): View
    {
        $pagamento->load('bambino');

        return view('pagamenti.ricevuta', [
            'pagamento' => $pagamento,
            'bambino' => $pagamento->bambino,
            'numeroRicevuta' => $pagamento->numeroRicevuta(),
            'dataStampa' => now(),
            'agevolazioni' => $pagamento->bambino->agevolazioniToscana((float) $pagamento->importo),
            'backUrl' => route('pagamenti.index', ['mese' => $pagamento->mese_riferimento]),
            'backLabel' => "Torna all'elenco pagamenti",
        ]);
    }
}
