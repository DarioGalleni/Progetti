<?php

namespace Tests\Feature;

use App\Models\Bambino;
use App\Models\GiornoChiusura;
use App\Models\Pagamento;
use App\Models\Pasto;
use App\Models\Presenza;
use App\Models\Sonno;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BambinoCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_shows_ciao_current_date_and_big_button_to_assenze(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 22, 10, 0, 0));

        $response = $this->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Ciao')
            ->assertSee('22/11/2026')
            ->assertSee('Per oggi non sono presenti avvisi')
            ->assertSee(route('presenze.index'), false);

        Carbon::setTestNow();
    }

    public function test_welcome_alerts_when_a_child_has_birthday_today(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 22, 10, 0, 0));

        $festeggiato = Bambino::factory()->create([
            'nome' => 'Alice',
            'cognome' => 'Galli',
            'data_di_nascita' => '2024-11-22',
        ]);

        $altro = Bambino::factory()->create([
            'nome' => 'Marco',
            'cognome' => 'Bruni',
            'data_di_nascita' => '2024-05-10',
        ]);

        $response = $this->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('compleanno', false)
            ->assertSee('Alice Galli')
            ->assertSee('compie')
            ->assertSee('2 anni')
            ->assertDontSee('Marco Bruni compie');

        Carbon::setTestNow();
    }

    public function test_index_displays_nome_cognome_and_data_di_nascita_of_each_child(): void
    {
        $bambino = Bambino::factory()->create([
            'nome' => 'Leonardo',
            'cognome' => 'Rossi',
            'data_di_nascita' => '2024-09-07',
        ]);

        $response = $this->get(route('bambini.index'));

        $response->assertOk()
            ->assertSee('Leonardo')
            ->assertSee('Rossi')
            ->assertSee($bambino->data_di_nascita->format('d/m/Y'));
    }

    public function test_admin_can_store_a_new_child_via_crud(): void
    {
        $payload = [
            'nome' => 'Giulia',
            'cognome' => 'Verdi',
            'data_di_nascita' => '2024-05-10',
            'luogo_di_nascita' => 'Firenze',
            'codice_fiscale' => 'vrdgli24e50d612x',
        ];

        $response = $this->post(route('bambini.store'), $payload);

        $bambino = Bambino::query()->first();
        $this->assertNotNull($bambino);
        $response->assertRedirect(route('bambini.show', $bambino));

        $this->assertDatabaseHas('bambinos', [
            'nome' => 'Giulia',
            'cognome' => 'Verdi',
            'luogo_di_nascita' => 'Firenze',
            'codice_fiscale' => 'VRDGLI24E50D612X',
        ]);
    }

    public function test_store_validates_required_fields_without_codice_fiscale_validation(): void
    {
        $response = $this->post(route('bambini.store'), [
            'nome' => '',
            'cognome' => '',
            'data_di_nascita' => '',
            'luogo_di_nascita' => '',
            'codice_fiscale' => 'SHORT',
        ]);

        $response->assertSessionHasErrors([
            'nome',
            'cognome',
            'data_di_nascita',
            'luogo_di_nascita',
        ]);
        $response->assertSessionDoesntHaveErrors(['codice_fiscale']);
    }

    public function test_show_displays_details_dynamic_age_and_monthly_attendance_accordion(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 22, 10, 0, 0));

        $bambino = Bambino::factory()->create([
            'nome' => 'Leonardo',
            'cognome' => 'Rossi',
            'data_di_nascita' => '2024-09-07',
            'luogo_di_nascita' => 'Roma',
            'codice_fiscale' => 'RSSLNR24P07H501K',
        ]);

        Presenza::query()->create([
            'bambino_id' => $bambino->id,
            'data' => '2026-11-20',
            'stato' => 'presente',
        ]);

        Presenza::query()->create([
            'bambino_id' => $bambino->id,
            'data' => '2026-11-19',
            'stato' => 'assente',
        ]);

        $response = $this->get(route('bambini.show', $bambino));

        $response->assertOk()
            ->assertSee('Leonardo')
            ->assertSee('Rossi')
            ->assertSee('07/09/2024')
            ->assertSee('Roma')
            ->assertSee('RSSLNR24P07H501K')
            ->assertSee('2 anni 2 mesi e 15 giorni')
            ->assertSee('accordionPresenzeMesi', false)
            ->assertSee('Settembre 2026')
            ->assertSee('Novembre 2026')
            ->assertSee('Luglio 2027')
            ->assertSee('nido-dot-green', false)
            ->assertSee('nido-dot-red', false)
            ->assertSee('nido-dot-black', false);

        // Giorno successivo: l'età cambia automaticamente
        Carbon::setTestNow(Carbon::create(2026, 11, 23, 10, 0, 0));

        $nextDayResponse = $this->get(route('bambini.show', $bambino->fresh()));
        $nextDayResponse->assertOk()
            ->assertSee('2 anni 2 mesi e 16 giorni');

        Carbon::setTestNow();
    }

    public function test_admin_can_update_child_attendance_for_today_before_23_59_and_cannot_update_other_days(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 18, 30, 0));

        $bambino = Bambino::factory()->create();

        // Aggiornamento presenza per oggi (presente -> pallino verde)
        $response = $this->post(route('presenze.update-today', $bambino), [
            'stato' => 'presente',
        ]);

        $response->assertRedirect();
        $presenza = Presenza::query()->where('bambino_id', $bambino->id)->whereDate('data', '2026-11-20')->first();
        $this->assertNotNull($presenza);
        $this->assertSame('presente', $presenza->stato);

        // Aggiornamento entro le 23:59 dello stesso giorno in assente (pallino rosso)
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 23, 58, 0));

        $this->post(route('presenze.update-today', $bambino), [
            'stato' => 'assente',
        ])->assertRedirect();

        $this->assertSame(1, Presenza::query()->where('bambino_id', $bambino->id)->count());
        $this->assertSame('assente', $presenza->fresh()?->stato);

        // Tentativo di modifica per un giorno diverso da oggi viene rifiutato
        $invalidDateResponse = $this->post(route('presenze.update-today', $bambino), [
            'stato' => 'presente',
            'data' => '2026-11-18',
        ]);

        $invalidDateResponse->assertSessionHasErrors(['data']);

        Carbon::setTestNow();
    }

    public function test_admin_can_update_shared_daily_meal_with_select_or_custom_value_before_23_59(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 12, 30, 0));

        $bambino = Bambino::factory()->create();
        $altroBambino = Bambino::factory()->create();

        // 0) La pagina cibo mostra il form unico senza duplicazioni per bambino
        $this->get(route('cibo.index'))
            ->assertOk()
            ->assertSee('Menu Unico per Tutti')
            ->assertSee(route('cibo.update-today'), false);

        // 1) Salvataggio con piatto e frutta da select predefinita
        $response = $this->post(route('cibo.update-today'), [
            'piatto_scelta' => 'Pastina con crema di verdure',
            'frutta_scelta' => 'Mela grattugiata',
        ]);

        $response->assertRedirect();
        $pasto = Pasto::query()->whereDate('data', '2026-11-20')->first();
        $this->assertNotNull($pasto);
        $this->assertSame(1, Pasto::query()->count());
        $this->assertSame('Pastina con crema di verdure', $pasto->piatto);
        $this->assertSame('Mela grattugiata', $pasto->frutta);

        // 2) Aggiornamento entro le 23:59 con valore personalizzato inserito manualmente
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 23, 45, 0));

        $this->post(route('cibo.update-today'), [
            'piatto_manuale' => 'Zuppetta di lenticchie rosse con riso',
            'frutta_manuale' => 'Kiwi maturo e banana',
            'note' => 'Menu biologico',
        ])->assertRedirect();

        $this->assertSame(1, Pasto::query()->count());
        $pastoAggiornato = $pasto->fresh();
        $this->assertSame('Zuppetta di lenticchie rosse con riso', $pastoAggiornato?->piatto);
        $this->assertSame('Kiwi maturo e banana', $pastoAggiornato?->frutta);
        $this->assertSame('Menu biologico', $pastoAggiornato?->note);

        // 3) Tentativo di modifica per un giorno diverso da oggi viene rifiutato
        $this->post(route('cibo.update-today'), [
            'piatto_scelta' => 'Pastina con crema di verdure',
            'frutta_scelta' => 'Mela grattugiata',
            'data' => '2026-11-18',
        ])->assertSessionHasErrors(['data']);

        // 4) Verifica che lo stesso menu compaia nello storico di tutti i bambini
        foreach ([$bambino, $altroBambino] as $b) {
            $this->get(route('bambini.show', $b))
                ->assertOk()
                ->assertSee('Zuppetta di lenticchie rosse con riso')
                ->assertSee('Kiwi maturo e banana');
        }

        Carbon::setTestNow();
    }

    public function test_admin_can_update_child_sleep_hours_manually_before_23_59(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 14, 0, 0));

        $bambino = Bambino::factory()->create();

        $response = $this->post(route('sonno.update-today', $bambino), [
            'ore_mattina' => '1 ora e mezza',
            'ore_pomeriggio' => '2 ore',
            'note' => 'Si è addormentato subito',
        ]);

        $response->assertRedirect();
        $sonno = Sonno::query()->where('bambino_id', $bambino->id)->whereDate('data', '2026-11-20')->first();
        $this->assertNotNull($sonno);
        $this->assertSame('1 ora e mezza', $sonno->ore_mattina);
        $this->assertSame('2 ore', $sonno->ore_pomeriggio);
        $this->assertSame('Si è addormentato subito', $sonno->note);

        // Verifica comparsa nello storico della show page
        $showResponse = $this->get(route('bambini.show', $bambino));
        $showResponse->assertOk()
            ->assertSee('1 ora e mezza')
            ->assertSee('2 ore')
            ->assertSee('Si è addormentato subito');

        Carbon::setTestNow();
    }

    public function test_admin_can_update_and_delete_a_child(): void
    {
        $bambino = Bambino::factory()->create([
            'nome' => 'Matteo',
            'cognome' => 'Neri',
            'data_di_nascita' => '2024-03-12',
            'luogo_di_nascita' => 'Torino',
            'codice_fiscale' => 'NREMTT24C12L219A',
        ]);

        $updateResponse = $this->put(route('bambini.update', $bambino), [
            'nome' => 'Matteo',
            'cognome' => 'Neri',
            'data_di_nascita' => '2024-03-12',
            'luogo_di_nascita' => 'Bologna',
            'codice_fiscale' => 'NREMTT24C12L219A',
        ]);

        $updateResponse->assertRedirect(route('bambini.show', $bambino));
        $this->assertDatabaseHas('bambinos', [
            'id' => $bambino->id,
            'luogo_di_nascita' => 'Bologna',
        ]);

        $deleteResponse = $this->delete(route('bambini.destroy', $bambino));
        $deleteResponse->assertRedirect(route('bambini.index'));
        $this->assertDatabaseMissing('bambinos', [
            'id' => $bambino->id,
        ]);
    }

    public function test_admin_can_record_monthly_payment_and_view_it_in_show_page(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 10, 0, 0));

        $bambino = Bambino::factory()->create();

        // Pagina Pagamenti index mostra il form
        $indexResponse = $this->get(route('pagamenti.index', ['mese' => '2026-11']));
        $indexResponse->assertOk()
            ->assertSee('Gestione Pagamenti e Rette')
            ->assertSee($bambino->nome);

        // Registrazione del pagamento per il mese di Novembre 2026
        $postResponse = $this->post(route('pagamenti.store-or-update', $bambino), [
            'mese_riferimento' => '2026-11',
            'importo' => '350.50',
            'data_pagamento' => '2026-11-05',
            'metodo_pagamento' => 'Bonifico Bancario',
            'note' => 'Pagamento retta mensile completa',
        ]);

        $postResponse->assertRedirect();
        $this->assertDatabaseHas('pagamenti', [
            'bambino_id' => $bambino->id,
            'mese_riferimento' => '2026-11',
            'importo' => 350.50,
            'metodo_pagamento' => 'Bonifico Bancario',
        ]);

        // Modifica dell'importo entro la fine del mese
        $updateResponse = $this->post(route('pagamenti.store-or-update', $bambino), [
            'mese_riferimento' => '2026-11',
            'importo' => '400.00',
            'data_pagamento' => '2026-11-05',
            'metodo_pagamento' => 'Bonifico Bancario',
            'note' => 'Adeguamento importo',
        ]);
        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('pagamenti', [
            'bambino_id' => $bambino->id,
            'mese_riferimento' => '2026-11',
            'importo' => 400.00,
        ]);

        // Verifica comparsa nell'accordion pagamenti della show page
        $showResponse = $this->get(route('bambini.show', $bambino));
        $showResponse->assertOk()
            ->assertSee('Stato Pagamenti e Rette')
            ->assertSee('€ 400,00')
            ->assertSee('Bonifico Bancario')
            ->assertSee('Adeguamento importo');

        // Annullamento del pagamento entro la fine del mese
        $pagamento = Pagamento::query()->where('bambino_id', $bambino->id)->where('mese_riferimento', '2026-11')->firstOrFail();
        $deleteResponse = $this->delete(route('pagamenti.destroy', $pagamento));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('pagamenti', [
            'id' => $pagamento->id,
        ]);

        Carbon::setTestNow();
    }

    public function test_payment_cannot_be_modified_or_deleted_after_end_of_month(): void
    {
        $bambino = Bambino::factory()->create();

        $pagamento = Pagamento::query()->create([
            'bambino_id' => $bambino->id,
            'mese_riferimento' => '2026-10',
            'titolo_mese' => 'Ottobre 2026',
            'importo' => 350.00,
            'data_pagamento' => '2026-10-10',
            'metodo_pagamento' => 'Bonifico Bancario',
        ]);

        // Ora siamo al 1 Dicembre 2026 (fine di Ottobre 2026 ampiamente trascorsa)
        Carbon::setTestNow(Carbon::create(2026, 12, 1, 10, 0, 0));

        // Tentativo di modifica retta per Ottobre 2026
        $updateAttempt = $this->post(route('pagamenti.store-or-update', $bambino), [
            'mese_riferimento' => '2026-10',
            'importo' => '500.00',
            'data_pagamento' => '2026-10-10',
        ]);
        $updateAttempt->assertSessionHas('error');
        $this->assertSame(350.00, (float) $pagamento->fresh()->importo);

        // Tentativo di cancellazione retta per Ottobre 2026
        $deleteAttempt = $this->delete(route('pagamenti.destroy', $pagamento));
        $deleteAttempt->assertSessionHas('error');
        $this->assertDatabaseHas('pagamenti', [
            'id' => $pagamento->id,
        ]);

        Carbon::setTestNow();
    }

    public function test_attendance_cannot_be_updated_when_nursery_is_closed(): void
    {
        // 2026-11-22 è Domenica (asilo chiuso di default)
        Carbon::setTestNow(Carbon::create(2026, 11, 22, 10, 0, 0));

        $bambino = Bambino::factory()->create();

        $response = $this->post(route('presenze.update-today', $bambino), [
            'stato' => 'presente',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('presenze', [
            'bambino_id' => $bambino->id,
            'data' => '2026-11-22',
        ]);

        Carbon::setTestNow();
    }

    public function test_admin_can_add_custom_closure_date_and_blocks_attendance(): void
    {
        // Supponiamo sia Venerdì 20 Novembre 2026 (normalmente giorno feriale aperto)
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 10, 0, 0));

        $bambino = Bambino::factory()->create();

        // Admin inserisce una chiusura straordinaria per oggi
        $storeChiusuraResponse = $this->post(route('presenze.chiusure.store'), [
            'data' => '2026-11-20',
            'motivo' => 'Assemblea sindacale straordinaria',
        ]);

        $storeChiusuraResponse->assertRedirect();
        $this->assertDatabaseHas('giorni_chiusura', [
            'motivo' => 'Assemblea sindacale straordinaria',
        ]);

        // Ora l'aggiornamento presenze per oggi deve essere rifiutato
        $postAttendanceResponse = $this->post(route('presenze.update-today', $bambino), [
            'stato' => 'presente',
        ]);

        $postAttendanceResponse->assertSessionHas('error');
        $this->assertDatabaseMissing('presenze', [
            'bambino_id' => $bambino->id,
            'data' => '2026-11-20',
        ]);

        // Rimozione della data di chiusura
        $chiusura = GiornoChiusura::query()->whereDate('data', '2026-11-20')->firstOrFail();
        $deleteChiusuraResponse = $this->delete(route('presenze.chiusure.destroy', $chiusura));
        $deleteChiusuraResponse->assertRedirect();
        $this->assertDatabaseMissing('giorni_chiusura', [
            'id' => $chiusura->id,
        ]);

        // Ora torna editabile
        $postAttendanceResponse2 = $this->post(route('presenze.update-today', $bambino), [
            'stato' => 'presente',
        ]);
        $postAttendanceResponse2->assertRedirect();
        $this->assertDatabaseHas('presenze', [
            'bambino_id' => $bambino->id,
            'stato' => 'presente',
        ]);

        Carbon::setTestNow();
    }

    public function test_admin_can_generate_and_print_payment_receipt_with_child_details(): void
    {
        $bambino = Bambino::factory()->create([
            'nome' => 'Camilla',
            'cognome' => 'De Luca',
            'codice_fiscale' => 'DLCCML24T45H501Y',
            'nome_padre' => 'Antonio De Luca',
            'nome_madre' => 'Sara Conti',
            'telefono_padre' => '+39 333 111 2222',
            'email_genitori' => 'famiglia.deluca@example.com',
        ]);

        $pagamento = Pagamento::query()->create([
            'bambino_id' => $bambino->id,
            'mese_riferimento' => '2026-11',
            'titolo_mese' => 'Novembre 2026',
            'importo' => 380.00,
            'data_pagamento' => '2026-11-08',
            'metodo_pagamento' => 'Bonifico Bancario',
            'note' => 'Pagamento quota mensile e laboratorio',
        ]);

        // Verifica che nella pagina index compaia il link per stampare la ricevuta
        $indexResponse = $this->get(route('pagamenti.index', ['mese' => '2026-11']));
        $indexResponse->assertOk()
            ->assertSee('Stampa Ricevuta')
            ->assertSee(route('pagamenti.ricevuta', $pagamento), false);

        // Accesso alla vista stampabile della ricevuta
        $receiptResponse = $this->get(route('pagamenti.ricevuta', $pagamento));
        $receiptResponse->assertOk()
            ->assertSee('RICEVUTA n.')
            ->assertSee('RIC-2026')
            ->assertSee('RETTA NOVEMBRE 2026 CAMILLA DE LUCA')
            ->assertSee('DLCCML24T45H501Y')
            ->assertSee('Antonio De Luca')
            ->assertSee('Sara Conti')
            ->assertSee('famiglia.deluca@example.com')
            ->assertSee('380,00')
            ->assertSee('08/11/2026')
            ->assertSee('Pagamento quota mensile e laboratorio');
    }

    public function test_isee_and_tuscany_nidi_gratis_rules_impact_show_and_receipt(): void
    {
        // Caso 1: Nato dal 01/01/2024 con ISEE <= 40.000 (Bonus INPS 3.600€/anno = 327,27€/mese + Nidi Gratis max 527,27€/mese)
        $storeResponse = $this->post(route('bambini.store'), [
            'nome' => 'Giulia',
            'cognome' => 'Verdi',
            'data_di_nascita' => '2024-05-10',
            'luogo_di_nascita' => 'Firenze',
            'codice_fiscale' => 'VRDGLI24E50D612K',
            'frequenza' => 'tempo_lungo',
            'isee_valore' => '28000.00',
            'isee_protocollo' => 'INPS-ISEE-2026-FI001',
            'isee_scadenza' => '2026-12-31',
        ]);

        $bambino2024 = Bambino::query()->where('codice_fiscale', 'VRDGLI24E50D612K')->firstOrFail();
        $storeResponse->assertRedirect(route('bambini.show', $bambino2024));

        // Su pagamenti.index la casella importo deve essere preimpostata a 660.00 per tempo_lungo
        $this->get(route('pagamenti.index', ['mese' => '2026-11']))
            ->assertOk()
            ->assertSee('660.00');

        $this->get(route('bambini.show', $bambino2024))
            ->assertOk()
            ->assertSee('28.000,00')
            ->assertSee('INPS-ISEE-2026-FI001')
            ->assertSee('327,27')
            ->assertSee('527,27')
            ->assertSee('660,00');

        $pagamento2024 = Pagamento::query()->create([
            'bambino_id' => $bambino2024->id,
            'mese_riferimento' => '2026-11',
            'titolo_mese' => 'Novembre 2026',
            'importo' => 660.00,
            'data_pagamento' => '2026-11-05',
            'metodo_pagamento' => 'Bonifico Bancario',
        ]);

        // Su retta 660€: QUOTA A CARICO FAMIGLIA 327,27€, QUOTA PARTE NIDI GRATIS 332,73€, TOTALE 660,00€
        $this->get(route('pagamenti.ricevuta', $pagamento2024))
            ->assertOk()
            ->assertSee('seicentosessanta/00')
            ->assertSee('QUOTA A CARICO FAMIGLIA')
            ->assertSee('327,27')
            ->assertSee('QUOTA PARTE NIDI GRATIS A.E. 2026/27 DECRETO 17418 DEL 31/7/26')
            ->assertSee('332,73')
            ->assertSee('660,00');

        // Modifica frequenza in tempo_corto (solo mattina -> 550.00€)
        $this->put(route('bambini.update', $bambino2024), [
            'nome' => 'Giulia',
            'cognome' => 'Verdi',
            'data_di_nascita' => '2024-05-10',
            'luogo_di_nascita' => 'Firenze',
            'codice_fiscale' => 'VRDGLI24E50D612K',
            'frequenza' => 'tempo_corto',
            'isee_valore' => '28000.00',
        ])->assertRedirect(route('bambini.show', $bambino2024));

        $this->assertSame(550.00, $bambino2024->fresh()->rettaMensileStandard());

        // Caso 2: Nato fino al 31/12/2023 con ISEE <= 25.000 (Bonus INPS 3.000€/anno = 272,73€/mese)
        $bambino2023 = Bambino::factory()->create([
            'data_di_nascita' => '2023-11-15',
            'isee_valore' => 20000.00,
            'nidi_gratis_toscana' => true,
        ]);

        $calc2023Low = $bambino2023->agevolazioniToscana(450.00);
        $this->assertSame(272.73, $calc2023Low['bonus_inps_mensile']);
        $this->assertSame(177.27, $calc2023Low['quota_nidi_gratis']);
        $this->assertSame(0.00, $calc2023Low['netto_a_carico_famiglia']);

        // Caso 3: Nato fino al 31/12/2023 con ISEE 25.001-40.000 (Bonus INPS 2.500€/anno = 227,27€/mese)
        $bambino2023->update(['isee_valore' => 32000.00]);
        $calc2023Mid = $bambino2023->fresh()->agevolazioniToscana(450.00);
        $this->assertSame(227.27, $calc2023Mid['bonus_inps_mensile']);
        $this->assertSame(222.73, $calc2023Mid['quota_nidi_gratis']);
        $this->assertSame(0.00, $calc2023Mid['netto_a_carico_famiglia']);

        // Caso 4: ISEE > 40.000€ (Bonus INPS base 136,37€/mese, Nidi Gratis non applicabile)
        $bambino2023->update(['isee_valore' => 45000.00]);
        $calcOver40k = $bambino2023->fresh()->agevolazioniToscana(450.00);
        $this->assertSame(136.37, $calcOver40k['bonus_inps_mensile']);
        $this->assertFalse($calcOver40k['nidi_gratis_idoneo']);
        $this->assertSame(0.00, $calcOver40k['quota_nidi_gratis']);
        $this->assertSame(313.63, $calcOver40k['netto_a_carico_famiglia']);
    }

    public function test_admin_can_update_custom_monthly_fee_from_show_and_edit_pages(): void
    {
        $bambino = Bambino::factory()->create([
            'nome' => 'Lorenzo',
            'cognome' => 'Conti',
            'frequenza' => 'tempo_lungo',
        ]);

        // Di default usa la tariffa standard per tempo lungo (660,00 €)
        $this->assertSame(660.00, $bambino->rettaMensileStandard());

        // La scheda show include il form inline per modificare la retta mensile
        $this->get(route('bambini.show', $bambino))
            ->assertOk()
            ->assertSee(route('bambini.update-retta', $bambino), false)
            ->assertSee('660,00');

        // Modifica della retta mensile direttamente dalla pagina show
        $this->patch(route('bambini.update-retta', $bambino), [
            'retta_mensile' => '520.50',
        ])->assertRedirect(route('bambini.show', $bambino))
            ->assertSessionHas('retta_aggiornata', true);

        $bambino->refresh();
        $this->assertSame(520.50, $bambino->rettaMensileStandard());

        // Verifica che la retta personalizzata compaia su show e sia preimpostata su pagamenti.index
        $this->get(route('bambini.show', $bambino))
            ->assertOk()
            ->assertSee('520,50');

        $this->get(route('pagamenti.index', ['mese' => '2026-11']))
            ->assertOk()
            ->assertSee('520.50');

        // Validazione: importo negativo rifiutato
        $this->patch(route('bambini.update-retta', $bambino), [
            'retta_mensile' => '-10',
        ])->assertSessionHasErrors(['retta_mensile']);

        // Svuotando la retta mensile viene ripristinata la tariffa standard della frequenza
        $this->patch(route('bambini.update-retta', $bambino), [
            'retta_mensile' => '',
        ])->assertRedirect(route('bambini.show', $bambino));

        $this->assertNull($bambino->fresh()->retta_mensile);
        $this->assertSame(660.00, $bambino->fresh()->rettaMensileStandard());

        // Modifica retta anche dal form di modifica anagrafica completa (PUT bambini.update)
        $this->put(route('bambini.update', $bambino), [
            'nome' => 'Lorenzo',
            'cognome' => 'Conti',
            'data_di_nascita' => $bambino->data_di_nascita->format('Y-m-d'),
            'luogo_di_nascita' => $bambino->luogo_di_nascita,
            'frequenza' => 'tempo_corto',
            'retta_mensile' => '490.00',
        ])->assertRedirect(route('bambini.show', $bambino));

        $this->assertSame(490.00, $bambino->fresh()->rettaMensileStandard());
    }
}
