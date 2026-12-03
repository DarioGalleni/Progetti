<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBambinoRequest;
use App\Http\Requests\UpdateBambinoRequest;
use App\Models\Bambino;
use App\Models\Pasto;
use App\Models\Presenza;
use App\Models\Sonno;
use App\Support\CalendarioNido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BambinoController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const CAMPI_ANAGRAFICA = [
        'nome',
        'cognome',
        'data_di_nascita',
        'luogo_di_nascita',
        'codice_fiscale',
        'frequenza',
        'retta_mensile',
        'nome_padre',
        'nome_madre',
        'telefono_padre',
        'telefono_madre',
        'email_genitori',
        'isee_valore',
        'isee_protocollo',
        'isee_scadenza',
    ];

    /**
     * Pagina principale con data odierna ed eventuali compleanni del giorno.
     */
    public function dashboard(): View
    {
        $festeggiati = Bambino::query()
            ->select(['id', 'nome', 'cognome', 'data_di_nascita'])
            ->whereMonth('data_di_nascita', now()->month)
            ->whereDay('data_di_nascita', now()->day)
            ->get();

        return view('welcome', [
            'festeggiati' => $festeggiati,
        ]);
    }

    public function index(): View
    {
        $bambini = Bambino::query()
            ->select(['id', 'nome', 'cognome', 'data_di_nascita', 'frequenza'])
            ->orderBy('cognome')
            ->orderBy('nome')
            ->get();

        return view('bambini.index', [
            'bambini' => $bambini,
        ]);
    }

    public function create(): View
    {
        return view('bambini.create');
    }

    public function store(StoreBambinoRequest $request): RedirectResponse
    {
        $bambino = Bambino::query()->create(
            $request->safe()->only(self::CAMPI_ANAGRAFICA)
        );

        return redirect()
            ->route('bambini.show', $bambino)
            ->with('success', "Scheda di {$bambino->nome} {$bambino->cognome} registrata.");
    }

    public function show(Bambino $bambino): View
    {
        $bambino->load([
            'presenze:id,bambino_id,data,stato',
            'sonni:id,bambino_id,data,ore_mattina,ore_pomeriggio,note',
            'pagamenti:id,bambino_id,mese_riferimento,titolo_mese,importo,data_pagamento,metodo_pagamento,note,ricevuta_disponibile',
        ]);

        $presenzeIndicizzate = $bambino->presenze->keyBy(
            fn (Presenza $p): string => $p->data->toDateString()
        );
        $pastiIndicizzati = Pasto::query()
            ->select(['id', 'data', 'piatto', 'frutta', 'note'])
            ->get()
            ->keyBy(fn (Pasto $p): string => $p->data->toDateString());
        $sonniIndicizzati = $bambino->sonni->keyBy(
            fn (Sonno $s): string => $s->data->toDateString()
        );
        $pagamentiIndicizzati = $bambino->pagamenti->keyBy('mese_riferimento');

        $mesiStorico = CalendarioNido::costruisciMesi($presenzeIndicizzate);

        foreach ($mesiStorico as &$mese) {
            foreach ($mese['giorni'] as &$giorno) {
                $giorno['pasto'] = $pastiIndicizzati->get($giorno['data']);
                $giorno['sonno'] = $sonniIndicizzati->get($giorno['data']);
            }
            $mese['pagamento'] = $pagamentiIndicizzati->get($mese['chiave']);
        }
        unset($mese, $giorno);

        return view('bambini.show', [
            'bambino' => $bambino,
            'mesiStorico' => $mesiStorico,
            'presenzaOggi' => $presenzeIndicizzate->get(now()->toDateString()),
            'agevolazioni' => $bambino->agevolazioniToscana(),
        ]);
    }

    public function edit(Bambino $bambino): View
    {
        return view('bambini.edit', [
            'bambino' => $bambino,
        ]);
    }

    public function update(UpdateBambinoRequest $request, Bambino $bambino): RedirectResponse
    {
        $bambino->update(
            $request->safe()->only(self::CAMPI_ANAGRAFICA)
        );

        return redirect()
            ->route('bambini.show', $bambino)
            ->with('success', "Dati di {$bambino->nome} {$bambino->cognome} aggiornati.");
    }

    public function updateRetta(Request $request, Bambino $bambino): RedirectResponse
    {
        $validated = $request->validate([
            'retta_mensile' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
        ], [
            'retta_mensile.numeric' => 'Inserisci un importo valido per la retta mensile.',
            'retta_mensile.min' => 'La retta mensile non può essere negativa.',
            'retta_mensile.max' => 'L\'importo inserito per la retta mensile è troppo alto.',
        ]);

        $retta = $validated['retta_mensile'] ?? null;

        $bambino->update([
            'retta_mensile' => $retta !== null && $retta !== '' ? round((float) $retta, 2) : null,
        ]);

        $importoFormattato = number_format($bambino->rettaMensileStandard(), 2, ',', '.');

        return redirect()
            ->route('bambini.show', $bambino)
            ->with('retta_aggiornata', true)
            ->with('success', "Retta mensile di {$bambino->nome} {$bambino->cognome} aggiornata a € {$importoFormattato}/mese.");
    }

    public function destroy(Bambino $bambino): RedirectResponse
    {
        $nomeCompleto = "{$bambino->nome} {$bambino->cognome}";
        $bambino->delete();

        return redirect()
            ->route('bambini.index')
            ->with('success', "Scheda di {$nomeCompleto} eliminata.");
    }
}
