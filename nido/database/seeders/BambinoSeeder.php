<?php

namespace Database\Seeders;

use App\Http\Controllers\PastoController;
use App\Models\Bambino;
use App\Models\Pagamento;
use App\Models\Pasto;
use App\Models\Presenza;
use App\Models\Sonno;
use App\Support\CalendarioNido;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BambinoSeeder extends Seeder
{
    public function run(): void
    {
        $bambiniIniziali = [
            [
                'nome' => 'Leonardo',
                'cognome' => 'Rossi',
                'data_di_nascita' => '2024-09-07',
                'luogo_di_nascita' => 'Firenze',
                'codice_fiscale' => 'RSSLNR24P07H501K',
                'frequenza' => 'tempo_lungo',
                'nome_padre' => 'Marco Rossi',
                'nome_madre' => 'Giulia Ferrari',
                'telefono_padre' => '+39 338 123 4567',
                'telefono_madre' => '+39 347 987 6543',
                'email_genitori' => 'famiglia.rossi@example.com',
                'isee_valore' => 21500.00,
                'isee_protocollo' => 'INPS-ISEE-2026-00184920A',
                'isee_scadenza' => '2026-12-31',
                'nidi_gratis_toscana' => true,
            ],
            [
                'nome' => 'Sofia',
                'cognome' => 'Bianchi',
                'data_di_nascita' => '2023-10-12',
                'luogo_di_nascita' => 'Lucca',
                'codice_fiscale' => 'BNCSFO25H52F205W',
                'frequenza' => 'tempo_corto',
                'nome_padre' => 'Alessandro Bianchi',
                'nome_madre' => 'Chiara Moretti',
                'telefono_padre' => '+39 333 456 7890',
                'telefono_madre' => '+39 349 654 3210',
                'email_genitori' => 'genitori.bianchi@example.com',
                'isee_valore' => 34200.00,
                'isee_protocollo' => 'INPS-ISEE-2026-00451289B',
                'isee_scadenza' => '2026-12-31',
                'nidi_gratis_toscana' => true,
            ],
            [
                'nome' => 'Tommaso',
                'cognome' => 'Esposito',
                'data_di_nascita' => '2025-12-18',
                'luogo_di_nascita' => 'Pisa',
                'codice_fiscale' => 'SPSTMS25T18F839Z',
                'frequenza' => 'tempo_lungo',
                'nome_padre' => 'Gennaro Esposito',
                'nome_madre' => 'Francesca Romano',
                'telefono_padre' => '+39 320 112 2334',
                'telefono_madre' => '+39 331 998 8776',
                'email_genitori' => 'famiglia.esposito@example.com',
                'isee_valore' => 45000.00,
                'isee_protocollo' => 'INPS-ISEE-2026-00912344C',
                'isee_scadenza' => '2026-12-31',
                'nidi_gratis_toscana' => false,
            ],
        ];

        DB::transaction(static function () use ($bambiniIniziali): void {
            foreach ($bambiniIniziali as $dati) {
                Bambino::query()->updateOrCreate(
                    ['codice_fiscale' => $dati['codice_fiscale']],
                    $dati
                );
            }

            $tuttiBambini = Bambino::query()->orderBy('id')->get();
            $inizioCalendario = Carbon::parse(CalendarioNido::INIZIO_ANNO);
            $limitePopolamento = Carbon::create(2026, 12, 10)->startOfDay();
            $oggiStr = now()->toDateString();
            $nowTimestamp = now();

            $piatti = array_merge(PastoController::PIATTI_PREDEFINITI, [
                'Vellutata di carote con pastina integrale',
                'Crema di patate e zucchine con ricotta fresca',
            ]);
            $frutta = PastoController::FRUTTA_PREDEFINITA;
            $notePasti = [null, null, 'Menu biologico a km 0', 'Preparazione fresca di giornata', null];
            $oreMattina = ['45 min', '1 ora', '30 min', null, '1 ora e 15 min'];
            $orePomeriggio = ['1 ora e mezza', '2 ore', '1h 45m', '1 ora e 15 min', '2h 10m'];
            $noteSonno = [null, null, 'Riposo tranquillo', 'Si è addormentato subito', 'Risveglio sereno', null];

            $mesiPagamenti = [
                ['chiave' => '2026-09', 'titolo' => 'Settembre 2026', 'data' => '2026-09-04', 'metodo' => 'Bonifico Bancario', 'note' => 'Retta mensile settembre'],
                ['chiave' => '2026-10', 'titolo' => 'Ottobre 2026', 'data' => '2026-10-05', 'metodo' => 'Bonifico Bancario', 'note' => 'Retta mensile ottobre'],
                ['chiave' => '2026-11', 'titolo' => 'Novembre 2026', 'data' => '2026-11-05', 'metodo' => 'POS / Carta', 'note' => 'Retta mensile novembre'],
                ['chiave' => '2026-12', 'titolo' => 'Dicembre 2026', 'data' => '2026-12-03', 'metodo' => 'RID / Addebito Diretto', 'note' => 'Retta mensile dicembre (acconto/saldo)'],
            ];

            $righePresenze = [];
            $righePasti = [];
            $righeSonni = [];
            $righePagamenti = [];

            $cursorePasti = $inizioCalendario->copy();
            while ($cursorePasti->lte($limitePopolamento)) {
                if (! CalendarioNido::isGiornoChiusura($cursorePasti)) {
                    $seed = $cursorePasti->dayOfYear;
                    $righePasti[] = [
                        'data' => $cursorePasti->toDateString(),
                        'piatto' => $piatti[$seed % count($piatti)],
                        'frutta' => $frutta[$seed % count($frutta)],
                        'note' => $notePasti[$seed % count($notePasti)],
                        'created_at' => $nowTimestamp,
                        'updated_at' => $nowTimestamp,
                    ];
                }

                $cursorePasti->addDay();
            }

            foreach ($tuttiBambini as $idx => $bambino) {
                $cursore = $inizioCalendario->copy();

                while ($cursore->lte($limitePopolamento)) {
                    if (! CalendarioNido::isGiornoChiusura($cursore)) {
                        $dataStr = $cursore->toDateString();
                        $seed = $cursore->dayOfYear + ($idx * 3);
                        $isAssente = ($dataStr !== $oggiStr && $dataStr !== '2026-12-10') && (($cursore->dayOfYear + $idx) % 9 === 0);

                        $righePresenze[] = [
                            'bambino_id' => $bambino->id,
                            'data' => $dataStr,
                            'stato' => $isAssente ? 'assente' : 'presente',
                            'created_at' => $nowTimestamp,
                            'updated_at' => $nowTimestamp,
                        ];

                        if (! $isAssente) {
                            $mattina = $oreMattina[$seed % count($oreMattina)];
                            $pomeriggio = $bambino->frequenza === 'tempo_corto'
                                ? null
                                : $orePomeriggio[($seed + $idx) % count($orePomeriggio)];

                            if ($mattina === null && $pomeriggio === null) {
                                $mattina = '45 min';
                            }

                            $righeSonni[] = [
                                'bambino_id' => $bambino->id,
                                'data' => $dataStr,
                                'ore_mattina' => $mattina,
                                'ore_pomeriggio' => $pomeriggio,
                                'note' => $noteSonno[$seed % count($noteSonno)],
                                'created_at' => $nowTimestamp,
                                'updated_at' => $nowTimestamp,
                            ];
                        }
                    }

                    $cursore->addDay();
                }

                foreach ($mesiPagamenti as $meseInfo) {
                    $righePagamenti[] = [
                        'bambino_id' => $bambino->id,
                        'mese_riferimento' => $meseInfo['chiave'],
                        'titolo_mese' => $meseInfo['titolo'],
                        'importo' => $bambino->rettaMensileStandard(),
                        'data_pagamento' => $meseInfo['data'],
                        'metodo_pagamento' => $meseInfo['metodo'],
                        'note' => $meseInfo['note'],
                        'ricevuta_disponibile' => $meseInfo['chiave'] !== '2026-12' || $idx < 2,
                        'created_at' => $nowTimestamp,
                        'updated_at' => $nowTimestamp,
                    ];
                }
            }

            // Scrittura batch in 4 sole query SQL atomiche invece di ~1.600 query singole
            Presenza::query()->upsert($righePresenze, ['bambino_id', 'data'], ['stato', 'updated_at']);
            Pasto::query()->upsert($righePasti, ['data'], ['piatto', 'frutta', 'note', 'updated_at']);
            Sonno::query()->upsert($righeSonni, ['bambino_id', 'data'], ['ore_mattina', 'ore_pomeriggio', 'note', 'updated_at']);
            Pagamento::query()->upsert($righePagamenti, ['bambino_id', 'mese_riferimento'], ['titolo_mese', 'importo', 'data_pagamento', 'metodo_pagamento', 'note', 'ricevuta_disponibile', 'updated_at']);
        });
    }
}
