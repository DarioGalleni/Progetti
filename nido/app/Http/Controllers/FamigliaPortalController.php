<?php

namespace App\Http\Controllers;

use App\Models\Bambino;
use App\Models\Pagamento;
use App\Models\Pasto;
use App\Models\Presenza;
use App\Models\Sonno;
use App\Support\CalendarioNido;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FamigliaPortalController extends Controller
{
    public function home(Request $request): View
    {
        $bambino = $this->bambinoAutenticato($request);
        $oggi = now();
        $oggiStr = $oggi->toDateString();
        $rangeOggi = [$oggiStr, $oggiStr.' 23:59:59'];

        // Query SARGable sugli indici composti (bambino_id, data) e pagamenti_famiglia_ricevute_idx
        $presenzaOggi = Presenza::query()
            ->select(['id', 'bambino_id', 'data', 'stato'])
            ->where('bambino_id', $bambino->id)
            ->whereBetween('data', $rangeOggi)
            ->first();

        $pastoOggi = Pasto::query()
            ->select(['id', 'data', 'piatto', 'frutta', 'note'])
            ->whereBetween('data', $rangeOggi)
            ->first();

        $sonnoOggi = Sonno::query()
            ->select(['id', 'bambino_id', 'data', 'ore_mattina', 'ore_pomeriggio', 'note'])
            ->where('bambino_id', $bambino->id)
            ->whereBetween('data', $rangeOggi)
            ->first();

        $ultimaRicevutaDisponibile = Pagamento::query()
            ->select(['id', 'bambino_id', 'mese_riferimento', 'titolo_mese', 'importo', 'ricevuta_disponibile'])
            ->where('bambino_id', $bambino->id)
            ->where('ricevuta_disponibile', true)
            ->orderByDesc('mese_riferimento')
            ->first();

        return view('famiglia.home', [
            'bambino' => $bambino,
            'oggi' => $oggi,
            'isOggiChiuso' => CalendarioNido::isGiornoChiusura($oggi),
            'motivoChiusuraOggi' => CalendarioNido::motivoChiusura($oggi),
            'presenzaOggi' => $presenzaOggi,
            'pastoOggi' => $pastoOggi,
            'sonnoOggi' => $sonnoOggi,
            'ultimaRicevutaDisponibile' => $ultimaRicevutaDisponibile,
        ]);
    }

    public function storico(Request $request): View
    {
        $bambino = $this->bambinoAutenticato($request);

        $sezioneAttiva = $request->string('tab')->toString();
        if (! in_array($sezioneAttiva, ['presenze', 'pasti', 'sonno'], true)) {
            $sezioneAttiva = 'presenze';
        }

        // Carica solo la relazione necessaria per il tab selezionato!
        if ($sezioneAttiva === 'presenze') {
            $bambino->load('presenze:id,bambino_id,data,stato');
            $presenzeIndicizzate = $bambino->presenze->keyBy(fn (Presenza $p): string => $p->data->toDateString());
            $mesiStorico = CalendarioNido::costruisciMesi($presenzeIndicizzate);
        } elseif ($sezioneAttiva === 'pasti') {
            $pastiIndicizzati = Pasto::query()
                ->select(['id', 'data', 'piatto', 'frutta', 'note'])
                ->get()
                ->keyBy(fn (Pasto $p): string => $p->data->toDateString());
            $mesiStorico = CalendarioNido::costruisciMesi();
            foreach ($mesiStorico as &$mese) {
                foreach ($mese['giorni'] as &$giorno) {
                    $giorno['pasto'] = $pastiIndicizzati->get($giorno['data']);
                }
            }
            unset($mese, $giorno);
        } else {
            $bambino->load('sonni:id,bambino_id,data,ore_mattina,ore_pomeriggio,note');
            $sonniIndicizzati = $bambino->sonni->keyBy(fn (Sonno $s): string => $s->data->toDateString());
            $mesiStorico = CalendarioNido::costruisciMesi();
            foreach ($mesiStorico as &$mese) {
                foreach ($mese['giorni'] as &$giorno) {
                    $giorno['sonno'] = $sonniIndicizzati->get($giorno['data']);
                }
            }
            unset($mese, $giorno);
        }

        return view('famiglia.storico', [
            'bambino' => $bambino,
            'mesiStorico' => $mesiStorico,
            'sezioneAttiva' => $sezioneAttiva,
        ]);
    }

    public function ricevute(Request $request): View
    {
        $bambino = $this->bambinoAutenticato($request);
        $bambino->load('pagamenti:id,bambino_id,mese_riferimento,titolo_mese,importo,data_pagamento,metodo_pagamento,note,ricevuta_disponibile');

        $pagamentiIndicizzati = $bambino->pagamenti->keyBy('mese_riferimento');
        $mesi = CalendarioNido::elencoMesi();

        foreach ($mesi as &$mese) {
            $mese['pagamento'] = $pagamentiIndicizzati->get($mese['chiave']);
        }
        unset($mese);

        return view('famiglia.ricevute', [
            'bambino' => $bambino,
            'mesi' => $mesi,
        ]);
    }

    public function mostraRicevuta(Request $request, Pagamento $pagamento): View
    {
        $bambino = $this->bambinoAutenticato($request);

        if ($pagamento->bambino_id !== $bambino->id || ! $pagamento->ricevuta_disponibile) {
            abort(403, 'Ricevuta non disponibile per la visualizzazione.');
        }

        return view('pagamenti.ricevuta', [
            'pagamento' => $pagamento,
            'bambino' => $bambino,
            'numeroRicevuta' => $pagamento->numeroRicevuta(),
            'dataStampa' => now(),
            'agevolazioni' => $bambino->agevolazioniToscana((float) $pagamento->importo),
            'backUrl' => route('famiglia.ricevute'),
            'backLabel' => 'Torna alle ricevute',
        ]);
    }

    public function profilo(Request $request): View
    {
        $bambino = $this->bambinoAutenticato($request);

        return view('famiglia.profilo', [
            'bambino' => $bambino,
            'agevolazioni' => $bambino->agevolazioniToscana(),
        ]);
    }

    private function bambinoAutenticato(Request $request): Bambino
    {
        /** @var Bambino $bambino */
        $bambino = $request->attributes->get('famiglia_bambino');

        return $bambino;
    }
}
