<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Screening;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $films = [
            [
                'titolo'      => 'Ombra Quantica',
                'descrizione' => 'Nel 2047, un fisico quantistico scopre che la realtà è una simulazione controllata da un\'entità aliena. Per salvare l\'umanità dovrà penetrare nel cuore del sistema e affrontare la sua stessa coscienza digitale. Un thriller sci-fi ad alto tasso di adrenalina che ridefinirà il tuo concetto di realtà.',
                'genere'      => 'Sci-Fi',
                'durata'      => 128,
                'regista'     => 'Marco Rossi',
                'anno'        => '2024',
                'locandina'   => 'ombra_quantica.jpg',
                'voto'        => 8.4,
                'attivo'      => true,
            ],
            [
                'titolo'      => 'L\'Ultimo Tramonto',
                'descrizione' => 'Sulla spettacolare costa amalfitana, due anime solitarie si incontrano per caso durante un tramonto indimenticabile. Tra la bellezza mozzafiato del Mediterraneo e i segreti del passato, nasce un amore che sfida il tempo e la distanza. Una storia romantica intensa e commovente.',
                'genere'      => 'Romantico',
                'durata'      => 105,
                'regista'     => 'Alessandro Bianchi',
                'anno'        => '2024',
                'locandina'   => 'ultimo_tramonto.jpg',
                'voto'        => 7.8,
                'attivo'      => true,
            ],
            [
                'titolo'      => 'La Cripta di Malebolge',
                'descrizione' => 'Un\'antica cripta medievale nasconde un segreto millenario. Quando un gruppo di archeologi irrompe nelle sue profondità, svegliano qualcosa che avrebbe dovuto restare dormiente per sempre. Ispirato ai versi dell\'Inferno dantesco, un horror gotico di rara intensità che ti terrà sveglio la notte.',
                'genere'      => 'Horror',
                'durata'      => 118,
                'regista'     => 'Valerio Serra',
                'anno'        => '2024',
                'locandina'   => 'cripta_malebolge.jpg',
                'voto'        => 7.2,
                'attivo'      => true,
            ],
            [
                'titolo'      => 'Codice Aurora',
                'descrizione' => 'L\'agente speciale Elena Greco ha 48 ore per sventare il più grande attacco terroristico della storia italiana. Tra i tetti di Roma, inseguimenti mozzafiato e doppi giochi politici, una donna contro un sistema corrotto. Un action thriller esplosivo con scenari romani mai visti così.',
                'genere'      => 'Azione',
                'durata'      => 114,
                'regista'     => 'Simone Garda',
                'anno'        => '2024',
                'locandina'   => 'codice_aurora.jpg',
                'voto'        => 8.1,
                'attivo'      => true,
            ],
        ];

        foreach ($films as $filmData) {
            $film = Film::create($filmData);

            // Crea 3 proiezioni per film nelle prossime settimane
            $orari = ['15:30', '18:00', '21:15'];
            $sale  = ['Sala 1', 'Sala 2', 'Sala 3'];

            foreach (range(0, 2) as $i) {
                Screening::create([
                    'film_id'      => $film->id,
                    'data_ora'     => now()->addDays(rand(1, 14))->setTimeFromTimeString($orari[$i]),
                    'sala'         => $sale[$i],
                    'posti_totali' => 100,
                ]);
            }
        }
    }
}
