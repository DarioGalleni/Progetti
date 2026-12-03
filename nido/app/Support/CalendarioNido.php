<?php

namespace App\Support;

use App\Models\GiornoChiusura;
use App\Models\Presenza;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CalendarioNido
{
    public const INIZIO_ANNO = '2026-09-01';

    public const FINE_ANNO = '2027-07-31';

    private const CACHE_KEY_CHIUSURE = 'nido.chiusure_straordinarie';

    /**
     * Cache in-memory per la durata della singola richiesta (evita query ripetute nei cicli).
     *
     * @var array<string, string>|null
     */
    private static ?array $chiusureInMemory = null;

    /**
     * @var array<int, string>
     */
    private const NOMI_MESI = [
        1 => 'Gennaio',
        2 => 'Febbraio',
        3 => 'Marzo',
        4 => 'Aprile',
        5 => 'Maggio',
        6 => 'Giugno',
        7 => 'Luglio',
        8 => 'Agosto',
        9 => 'Settembre',
        10 => 'Ottobre',
        11 => 'Novembre',
        12 => 'Dicembre',
    ];

    /**
     * @var array<int, string>
     */
    private const GIORNI_SETTIMANA = [
        1 => 'Lun',
        2 => 'Mar',
        3 => 'Mer',
        4 => 'Gio',
        5 => 'Ven',
        6 => 'Sab',
        0 => 'Dom',
    ];

    /**
     * @return array<string, string>
     */
    public static function festivita(): array
    {
        return [
            '2026-11-01' => 'Tutti i Santi',
            '2026-12-08' => 'Immacolata Concezione',
            '2026-12-25' => 'Natale',
            '2026-12-26' => 'Santo Stefano',
            '2027-01-01' => 'Capodanno',
            '2027-01-06' => 'Epifania',
            '2027-03-28' => 'Pasqua',
            '2027-03-29' => "Lunedì dell'Angelo",
            '2027-04-25' => 'Festa della Liberazione',
            '2027-05-01' => 'Festa dei Lavoratori',
            '2027-06-02' => 'Festa della Repubblica',
        ];
    }

    /**
     * Restituisce le chiusure straordinarie usando cache in-memory + Laravel Cache
     * (1 sola query al posto di centinaia durante la costruzione del calendario).
     *
     * @return array<string, string>
     */
    public static function chiusureStraordinarie(): array
    {
        if (self::$chiusureInMemory !== null) {
            return self::$chiusureInMemory;
        }

        try {
            self::$chiusureInMemory = Cache::remember(self::CACHE_KEY_CHIUSURE, 3600, static function (): array {
                return GiornoChiusura::query()
                    ->select(['data', 'motivo'])
                    ->get()
                    ->mapWithKeys(static function (GiornoChiusura $item): array {
                        return [$item->data->toDateString() => (string) $item->motivo];
                    })
                    ->all();
            });

            return self::$chiusureInMemory;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * Invalida la cache delle chiusure straordinarie (chiamata automaticamente su save/delete).
     */
    public static function svuotaCacheChiusure(): void
    {
        self::$chiusureInMemory = null;
        Cache::forget(self::CACHE_KEY_CHIUSURE);
    }

    public static function isGiornoChiusura(CarbonInterface $date): bool
    {
        if ($date->isWeekend()) {
            return true;
        }

        $dateString = $date->toDateString();

        return array_key_exists($dateString, self::festivita())
            || array_key_exists($dateString, self::chiusureStraordinarie());
    }

    public static function motivoChiusura(CarbonInterface $date): ?string
    {
        $dateString = $date->toDateString();

        $chiusureExtra = self::chiusureStraordinarie();
        if (isset($chiusureExtra[$dateString])) {
            return $chiusureExtra[$dateString].' (Chiusura Asilo)';
        }

        $festivita = self::festivita();
        if (isset($festivita[$dateString])) {
            return $festivita[$dateString];
        }

        if ($date->isSaturday()) {
            return 'Sabato (Asilo chiuso)';
        }

        if ($date->isSunday()) {
            return 'Domenica (Asilo chiuso)';
        }

        return null;
    }

    public static function statoGiorno(CarbonInterface $date, ?Presenza $presenza = null): string
    {
        if ($presenza !== null && in_array($presenza->stato, ['presente', 'assente'], true)) {
            return $presenza->stato;
        }

        if (self::isGiornoChiusura($date)) {
            return 'chiuso';
        }

        return 'non_registrato';
    }

    /**
     * Costruisce la struttura di un singolo mese (es. "2026-11") evitando di calcolare gli altri 10 mesi.
     *
     * @param  Collection<string, Presenza>|null  $presenzePerData
     * @return array<string, mixed>
     */
    public static function costruisciMeseSingolo(string $chiaveMese, ?Collection $presenzePerData = null): array
    {
        $presenzePerData ??= collect();
        $inizioMese = Carbon::createFromFormat('Y-m', $chiaveMese)->startOfMonth();
        $fineMese = $inizioMese->copy()->endOfMonth();
        $oggi = now()->toDateString();
        $meseCorrenteKey = now()->format('Y-m');

        // Precarica una sola volta festività e chiusure
        $festivita = self::festivita();
        $chiusureExtra = self::chiusureStraordinarie();

        $giorni = [];
        $totalePresenti = 0;
        $totaleAssenti = 0;
        $totaleChiusi = 0;

        $giornoCursore = $inizioMese->copy();
        while ($giornoCursore->lte($fineMese)) {
            $dataStr = $giornoCursore->toDateString();
            /** @var Presenza|null $record */
            $record = $presenzePerData->get($dataStr);

            $isChiusura = $giornoCursore->isWeekend()
                || isset($festivita[$dataStr])
                || isset($chiusureExtra[$dataStr]);

            if ($record !== null && in_array($record->stato, ['presente', 'assente'], true)) {
                $stato = $record->stato;
            } elseif ($isChiusura) {
                $stato = 'chiuso';
            } else {
                $stato = 'non_registrato';
            }

            if ($stato === 'presente') {
                $totalePresenti++;
            } elseif ($stato === 'assente') {
                $totaleAssenti++;
            } elseif ($stato === 'chiuso') {
                $totaleChiusi++;
            }

            $motivo = null;
            if (isset($chiusureExtra[$dataStr])) {
                $motivo = $chiusureExtra[$dataStr].' (Chiusura Asilo)';
            } elseif (isset($festivita[$dataStr])) {
                $motivo = $festivita[$dataStr];
            } elseif ($giornoCursore->isSaturday()) {
                $motivo = 'Sabato (Asilo chiuso)';
            } elseif ($giornoCursore->isSunday()) {
                $motivo = 'Domenica (Asilo chiuso)';
            }

            $giorni[] = [
                'data' => $dataStr,
                'giorno' => $giornoCursore->format('d'),
                'nome_giorno' => self::GIORNI_SETTIMANA[$giornoCursore->dayOfWeek],
                'stato' => $stato,
                'motivo_chiusura' => $motivo,
                'is_oggi' => $dataStr === $oggi,
                'is_chiusura' => $isChiusura,
            ];

            $giornoCursore->addDay();
        }

        return [
            'chiave' => $chiaveMese,
            'titolo' => self::NOMI_MESI[$inizioMese->month].' '.$inizioMese->year,
            'inizio_mese' => $inizioMese->toDateString(),
            'fine_mese' => $fineMese->toDateString(),
            'is_mese_corrente' => $chiaveMese === $meseCorrenteKey,
            'totale_presenti' => $totalePresenti,
            'totale_assenti' => $totaleAssenti,
            'totale_chiusi' => $totaleChiusi,
            'giorni' => $giorni,
        ];
    }

    /**
     * Costruisce tutti i mesi dall'1 Settembre 2026 al 31 Luglio 2027.
     *
     * @param  Collection<string, Presenza>|null  $presenzePerData
     * @return array<int, array<string, mixed>>
     */
    public static function costruisciMesi(?Collection $presenzePerData = null): array
    {
        $inizio = Carbon::parse(self::INIZIO_ANNO)->startOfMonth();
        $fine = Carbon::parse(self::FINE_ANNO)->endOfMonth();

        $mesi = [];
        $cursoreMese = $inizio->copy();

        while ($cursoreMese->lte($fine)) {
            $mesi[] = self::costruisciMeseSingolo($cursoreMese->format('Y-m'), $presenzePerData);
            $cursoreMese->addMonth();
        }

        return $mesi;
    }

    /**
     * Elenco leggero (solo chiave + titolo) dei mesi dell'anno educativo senza generare 334 giorni.
     *
     * @return array<int, array{chiave: string, titolo: string, inizio_mese: string, fine_mese: string}>
     */
    public static function elencoMesi(): array
    {
        $inizio = Carbon::parse(self::INIZIO_ANNO)->startOfMonth();
        $fine = Carbon::parse(self::FINE_ANNO)->endOfMonth();

        $elenco = [];
        $cursore = $inizio->copy();

        while ($cursore->lte($fine)) {
            $elenco[] = [
                'chiave' => $cursore->format('Y-m'),
                'titolo' => self::NOMI_MESI[$cursore->month].' '.$cursore->year,
                'inizio_mese' => $cursore->toDateString(),
                'fine_mese' => $cursore->copy()->endOfMonth()->toDateString(),
            ];
            $cursore->addMonth();
        }

        return $elenco;
    }

    /**
     * Risolve il mese richiesto (o il mese corrente) generando i giorni solo per quel mese.
     *
     * @return array{mesi: array<int, array{chiave: string, titolo: string, inizio_mese: string, fine_mese: string}>, chiave: string, dettaglio: array<string, mixed>}
     */
    public static function risolviMese(?string $meseRichiesto = null): array
    {
        $mesi = self::elencoMesi();
        $chiavi = array_column($mesi, 'chiave');
        $meseCorrente = now()->format('Y-m');

        if ($meseRichiesto !== null && in_array($meseRichiesto, $chiavi, true)) {
            $chiave = $meseRichiesto;
        } elseif (in_array($meseCorrente, $chiavi, true)) {
            $chiave = $meseCorrente;
        } else {
            $chiave = $chiavi[0];
        }

        return [
            'mesi' => $mesi,
            'chiave' => $chiave,
            'dettaglio' => self::costruisciMeseSingolo($chiave),
        ];
    }
}
