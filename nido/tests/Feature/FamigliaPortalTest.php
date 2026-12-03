<?php

namespace Tests\Feature;

use App\Http\Controllers\FamigliaAuthController;
use App\Models\Bambino;
use App\Models\Pagamento;
use App\Models\Pasto;
use App\Models\Presenza;
use App\Models\Sonno;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FamigliaPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_family_is_redirected_to_login(): void
    {
        $this->get(route('famiglia.home'))
            ->assertRedirect(route('famiglia.login'));

        $this->get(route('famiglia.storico'))
            ->assertRedirect(route('famiglia.login'));

        $this->get(route('famiglia.ricevute'))
            ->assertRedirect(route('famiglia.login'));
    }

    public function test_first_access_flow_sets_password_and_security_question_and_logs_in(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 20, 14, 0, 0));

        $bambino = Bambino::factory()->create([
            'nome' => 'Leonardo',
            'cognome' => 'Rossi',
            'codice_fiscale' => 'RSSLNR24P07H501K',
        ]);

        Presenza::query()->create([
            'bambino_id' => $bambino->id,
            'data' => '2026-11-20',
            'stato' => 'presente',
        ]);
        Pasto::query()->create([
            'data' => '2026-11-20',
            'piatto' => 'Risotto alla zucca e parmigiano',
            'frutta' => 'Mela grattugiata',
        ]);
        Sonno::query()->create([
            'bambino_id' => $bambino->id,
            'data' => '2026-11-20',
            'ore_mattina' => '45 min',
            'ore_pomeriggio' => '1 ora e mezza',
        ]);

        // 1. Tentativo di accesso prima dell'attivazione reindirizza a primo accesso
        $this->post(route('famiglia.login.submit'), [
            'codice_fiscale' => 'rsslNr24p07h501k',
        ])->assertRedirect(route('famiglia.primo-accesso', ['codice_fiscale' => 'RSSLNR24P07H501K']));

        // 2. Pagina primo accesso contiene le domande segrete preimpostate
        $domanda = FamigliaAuthController::DOMANDE_SEGRETE[0];
        $this->get(route('famiglia.primo-accesso'))
            ->assertOk()
            ->assertSee($domanda);

        // 3. Attivazione con CF, password e domanda/risposta segreta
        $this->post(route('famiglia.primo-accesso.submit'), [
            'codice_fiscale' => 'RSSLNR24P07H501K',
            'password' => 'segreta123',
            'password_confirmation' => 'segreta123',
            'domanda_segreta' => $domanda,
            'risposta_segreta' => 'Fido',
        ])->assertRedirect(route('famiglia.home'));

        $bambino->refresh();
        $this->assertTrue($bambino->haAccessoFamigliaAttivo());
        $this->assertSame($domanda, $bambino->famiglia_domanda_segreta);
        $this->assertTrue(Hash::check('segreta123', (string) $bambino->famiglia_password));
        $this->assertTrue(Hash::check('fido', (string) $bambino->famiglia_risposta_segreta));

        // 4. Homepage famiglia mostra tutti i dettagli della giornata odierna
        $this->get(route('famiglia.home'))
            ->assertOk()
            ->assertSee('Leonardo Rossi')
            ->assertSee('Presente al nido')
            ->assertSee('Risotto alla zucca e parmigiano')
            ->assertSee('Mela grattugiata')
            ->assertSee('45 min')
            ->assertSee('1 ora e mezza');

        // 5. Storico accessibile su tutti i tab (presenze, pasti, sonno)
        $this->get(route('famiglia.storico', ['tab' => 'presenze']))
            ->assertOk()
            ->assertSee('Novembre 2026');

        $this->get(route('famiglia.storico', ['tab' => 'pasti']))
            ->assertOk()
            ->assertSee('Risotto alla zucca e parmigiano');

        $this->get(route('famiglia.storico', ['tab' => 'sonno']))
            ->assertOk()
            ->assertSee('1 ora e mezza');

        Carbon::setTestNow();
    }

    public function test_family_can_recover_password_via_security_question(): void
    {
        $domanda = FamigliaAuthController::DOMANDE_SEGRETE[2];

        $bambino = Bambino::factory()->create([
            'codice_fiscale' => 'BNCSFO25H52F205W',
        ]);
        $bambino->forceFill([
            'famiglia_password' => Hash::make('vecchia123'),
            'famiglia_domanda_segreta' => $domanda,
            'famiglia_risposta_segreta' => Hash::make('bianchi'),
            'famiglia_attivata_at' => now(),
        ])->save();

        // Step 1: ricerca per CF mostra la domanda segreta
        $this->post(route('famiglia.recupero.cerca'), [
            'codice_fiscale' => 'BNCSFO25H52F205W',
        ])->assertRedirect(route('famiglia.recupero', ['codice_fiscale' => 'BNCSFO25H52F205W']));

        $this->get(route('famiglia.recupero', ['codice_fiscale' => 'BNCSFO25H52F205W']))
            ->assertOk()
            ->assertSee($domanda);

        // Risposta errata viene rifiutata
        $this->post(route('famiglia.recupero.reset'), [
            'codice_fiscale' => 'BNCSFO25H52F205W',
            'risposta_segreta' => 'sbagliata',
            'password' => 'nuovaPassword99',
            'password_confirmation' => 'nuovaPassword99',
        ])->assertSessionHasErrors('risposta_segreta');

        // Risposta corretta (anche maiuscola/con spazi) aggiorna la password
        $this->post(route('famiglia.recupero.reset'), [
            'codice_fiscale' => 'BNCSFO25H52F205W',
            'risposta_segreta' => '  BIANCHI ',
            'password' => 'nuovaPassword99',
            'password_confirmation' => 'nuovaPassword99',
        ])->assertRedirect(route('famiglia.login'));

        // Accesso con la nuova password
        $this->post(route('famiglia.login.submit'), [
            'codice_fiscale' => 'BNCSFO25H52F205W',
            'password' => 'nuovaPassword99',
        ])->assertRedirect(route('famiglia.home'));
    }

    public function test_family_sees_receipt_only_when_admin_makes_it_available_and_only_for_own_child(): void
    {
        $bambino = Bambino::factory()->create([
            'nome' => 'Sofia',
            'cognome' => 'Bianchi',
            'codice_fiscale' => 'BNCSFO25H52F205W',
            'frequenza' => 'tempo_lungo',
            'isee_valore' => 25000.00,
        ]);
        $bambino->forceFill([
            'famiglia_password' => Hash::make('password123'),
            'famiglia_domanda_segreta' => FamigliaAuthController::DOMANDE_SEGRETE[0],
            'famiglia_risposta_segreta' => Hash::make('pluto'),
            'famiglia_attivata_at' => now(),
        ])->save();

        $altroBambino = Bambino::factory()->create();

        $pagamentoProprio = Pagamento::query()->create([
            'bambino_id' => $bambino->id,
            'mese_riferimento' => '2026-11',
            'titolo_mese' => 'Novembre 2026',
            'importo' => 660.00,
            'data_pagamento' => '2026-11-05',
            'metodo_pagamento' => 'Bonifico Bancario',
            'ricevuta_disponibile' => false,
        ]);

        $pagamentoAltro = Pagamento::query()->create([
            'bambino_id' => $altroBambino->id,
            'mese_riferimento' => '2026-11',
            'titolo_mese' => 'Novembre 2026',
            'importo' => 550.00,
            'data_pagamento' => '2026-11-05',
            'metodo_pagamento' => 'Bonifico Bancario',
            'ricevuta_disponibile' => true,
        ]);

        // Accesso famiglia
        $this->post(route('famiglia.login.submit'), [
            'codice_fiscale' => 'BNCSFO25H52F205W',
            'password' => 'password123',
        ])->assertRedirect(route('famiglia.home'));

        // Ricevuta NON ancora pubblicata dall'admin -> in attesa e accesso diretto 403
        $this->get(route('famiglia.ricevute'))
            ->assertOk()
            ->assertSee('in attesa di pubblicazione');

        $this->get(route('famiglia.ricevute.show', $pagamentoProprio))
            ->assertForbidden();

        // Ricevuta di un altro bambino -> sempre 403
        $this->get(route('famiglia.ricevute.show', $pagamentoAltro))
            ->assertForbidden();

        // L'amministrazione rende disponibile la ricevuta
        $this->post(route('pagamenti.toggle-ricevuta', $pagamentoProprio))
            ->assertRedirect();
        $this->assertTrue($pagamentoProprio->fresh()->ricevuta_disponibile);

        // Ora la famiglia può visualizzare e stampare la ricevuta
        $this->get(route('famiglia.ricevute'))
            ->assertOk()
            ->assertSee('Visualizza / Stampa Ricevuta');

        $this->get(route('famiglia.ricevute.show', $pagamentoProprio))
            ->assertOk()
            ->assertSee('RICEVUTA n.')
            ->assertSee('RETTA NOVEMBRE 2026 SOFIA BIANCHI')
            ->assertSee('660,00');
    }
}
