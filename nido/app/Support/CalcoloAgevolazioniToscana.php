<?php

namespace App\Support;

use App\Models\Bambino;
use Carbon\CarbonInterface;

class CalcoloAgevolazioniToscana
{
    public const SOGLIA_ISEE_NIDI_GRATIS = 40000.00;

    public const MAX_MENSILE_NIDI_GRATIS = 527.27;

    public const DATA_SPARTIACQUE_NASCITA = '2024-01-01';

    /**
     * Calcola le agevolazioni spettanti secondo la normativa vigente INPS (Bonus Asilo Nido)
     * e Regione Toscana ("Nidi Gratis" - soglia ISEE 40.000 €, copertura fino a 527,27 €/mese su 11 mesi).
     *
     * @return array<string, mixed>
     */
    public static function calcola(Bambino $bambino, ?float $importoRettaMensile = null): array
    {
        $dataNascita = $bambino->data_di_nascita;
        $isNatoDal2024 = $dataNascita instanceof CarbonInterface
            && $dataNascita->toDateString() >= self::DATA_SPARTIACQUE_NASCITA;

        $isee = $bambino->isee_valore !== null ? (float) $bambino->isee_valore : null;

        if ($isNatoDal2024) {
            $categoriaNascita = 'Nati dal 01/01/2024';

            if ($isee !== null && $isee <= 40000.00) {
                $fasciaIseeLabel = 'ISEE fino a 40.000,00 €';
                $bonusInpsAnnuo = 3600.00;
                $bonusInpsMensile = 327.27;
            } else {
                $fasciaIseeLabel = $isee === null
                    ? 'ISEE non dichiarato / assente'
                    : 'ISEE superiore a 40.000,00 €';
                $bonusInpsAnnuo = 1500.00;
                $bonusInpsMensile = 136.37;
            }
        } else {
            $categoriaNascita = 'Nati fino al 31/12/2023';

            if ($isee !== null && $isee <= 25000.00) {
                $fasciaIseeLabel = 'ISEE fino a 25.000,00 €';
                $bonusInpsAnnuo = 3000.00;
                $bonusInpsMensile = 272.73;
            } elseif ($isee !== null && $isee <= 40000.00) {
                $fasciaIseeLabel = 'ISEE da 25.000,01 € a 40.000,00 €';
                $bonusInpsAnnuo = 2500.00;
                $bonusInpsMensile = 227.27;
            } else {
                $fasciaIseeLabel = $isee === null
                    ? 'ISEE non dichiarato / assente'
                    : 'ISEE superiore a 40.000,00 €';
                $bonusInpsAnnuo = 1500.00;
                $bonusInpsMensile = 136.37;
            }
        }

        $nidiGratisIdoneo = $isee !== null
            && $isee <= self::SOGLIA_ISEE_NIDI_GRATIS;

        $nidiGratisMassimaleMensile = $nidiGratisIdoneo ? self::MAX_MENSILE_NIDI_GRATIS : 0.00;

        $risultato = [
            'is_nato_dal_2024' => $isNatoDal2024,
            'categoria_nascita' => $categoriaNascita,
            'isee_valore' => $isee,
            'fascia_isee_label' => $fasciaIseeLabel,
            'bonus_inps_annuo' => $bonusInpsAnnuo,
            'bonus_inps_mensile' => $bonusInpsMensile,
            'nidi_gratis_idoneo' => $nidiGratisIdoneo,
            'nidi_gratis_massimale_mensile' => $nidiGratisMassimaleMensile,
            'copertura_massima_mensile_totale' => round($bonusInpsMensile + $nidiGratisMassimaleMensile, 2),
        ];

        if ($importoRettaMensile !== null) {
            $rettaLorda = max(0.0, round($importoRettaMensile, 2));
            $quotaBonusInps = round(min($rettaLorda, $bonusInpsMensile), 2);
            $eccedenzaDopoInps = round(max(0.0, $rettaLorda - $quotaBonusInps), 2);
            $quotaNidiGratis = round(min($eccedenzaDopoInps, $nidiGratisMassimaleMensile), 2);
            $totaleAgevolazioni = round($quotaBonusInps + $quotaNidiGratis, 2);
            $nettoFamiglia = round(max(0.0, $rettaLorda - $totaleAgevolazioni), 2);

            $risultato['retta_lorda'] = $rettaLorda;
            $risultato['quota_bonus_inps'] = $quotaBonusInps;
            $risultato['quota_nidi_gratis'] = $quotaNidiGratis;
            $risultato['quota_a_carico_famiglia_ricevuta'] = round(max(0.0, $rettaLorda - $quotaNidiGratis), 2);
            $risultato['totale_agevolazioni'] = $totaleAgevolazioni;
            $risultato['netto_a_carico_famiglia'] = $nettoFamiglia;
        }

        return $risultato;
    }

    /**
     * Converte un importo numerico in lettere in italiano nel formato ricevuta (es. 660.00 -> "seicentosessanta/00").
     */
    public static function importoInLettere(float $importo): string
    {
        $centesimi = (int) round(($importo - floor($importo)) * 100);
        $intero = (int) floor($importo);

        return self::numeroInteroInLettere($intero).'/'.str_pad((string) $centesimi, 2, '0', STR_PAD_LEFT);
    }

    private static function numeroInteroInLettere(int $n): string
    {
        if ($n === 0) {
            return 'zero';
        }

        $unita = ['', 'uno', 'due', 'tre', 'quattro', 'cinque', 'sei', 'sette', 'otto', 'nove', 'dieci', 'undici', 'dodici', 'tredici', 'quattordici', 'quindici', 'sedici', 'diciassette', 'diciotto', 'diciannove'];
        $decine = ['', '', 'venti', 'trenta', 'quaranta', 'cinquanta', 'sessanta', 'settanta', 'ottanta', 'novanta'];

        $parti = [];

        if ($n >= 1000) {
            $migliaia = intdiv($n, 1000);
            $n %= 1000;
            $parti[] = $migliaia === 1 ? 'mille' : self::numeroInteroInLettere($migliaia).'mila';
        }

        if ($n >= 100) {
            $centinaia = intdiv($n, 100);
            $n %= 100;
            $parti[] = ($centinaia === 1 ? '' : $unita[$centinaia]).'cento';
        }

        if ($n >= 20) {
            $d = intdiv($n, 10);
            $u = $n % 10;
            $parolaDecina = $decine[$d];
            if ($u === 1 || $u === 8) {
                $parolaDecina = substr($parolaDecina, 0, -1);
            }
            $parti[] = $parolaDecina.$unita[$u];
        } elseif ($n > 0) {
            $parti[] = $unita[$n];
        }

        return implode('', $parti);
    }
}
