<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureFamigliaAuthenticated;
use App\Models\Bambino;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FamigliaAuthController extends Controller
{
    /**
     * Elenco preimpostato delle domande di sicurezza per il recupero password.
     *
     * @var array<int, string>
     */
    public const DOMANDE_SEGRETE = [
        'Qual è il nome del tuo primo animale domestico?',
        'In quale città sono nati i tuoi genitori?',
        'Qual è il cognome da nubile di tua madre?',
        'Qual è il nome della tua scuola elementare?',
        'Qual è il titolo del tuo libro o film preferito?',
        'Qual è il nome del tuo migliore amico d\'infanzia?',
    ];

    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has(EnsureFamigliaAuthenticated::SESSION_KEY)) {
            return redirect()->route('famiglia.home');
        }

        return view('famiglia.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $codiceFiscale = strtoupper(trim((string) $request->input('codice_fiscale')));
        $request->merge(['codice_fiscale' => $codiceFiscale]);

        $validated = $request->validate([
            'codice_fiscale' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string'],
        ], [
            'codice_fiscale.required' => 'Inserisci il codice fiscale del bambino.',
        ]);

        $bambino = Bambino::query()
            ->where('codice_fiscale', $validated['codice_fiscale'])
            ->first();

        if ($bambino === null) {
            return back()
                ->withInput($request->only('codice_fiscale'))
                ->withErrors(['codice_fiscale' => 'Nessun bambino trovato con questo codice fiscale.']);
        }

        if (! $bambino->haAccessoFamigliaAttivo()) {
            return redirect()
                ->route('famiglia.primo-accesso', ['codice_fiscale' => $validated['codice_fiscale']])
                ->with('info', 'Primo accesso rilevato: imposta la password e la domanda di sicurezza per attivare il profilo famiglia.');
        }

        if (empty($validated['password']) || ! Hash::check($validated['password'], (string) $bambino->famiglia_password)) {
            return back()
                ->withInput($request->only('codice_fiscale'))
                ->withErrors(['password' => 'Password non corretta. Riprova o usa il recupero password.']);
        }

        $request->session()->regenerate();
        $request->session()->put(EnsureFamigliaAuthenticated::SESSION_KEY, $bambino->id);

        return redirect()->route('famiglia.home');
    }

    public function showPrimoAccesso(Request $request): View|RedirectResponse
    {
        if ($request->session()->has(EnsureFamigliaAuthenticated::SESSION_KEY)) {
            return redirect()->route('famiglia.home');
        }

        return view('famiglia.auth.primo-accesso', [
            'codiceFiscalePrecompilato' => strtoupper(trim((string) $request->query('codice_fiscale', ''))),
            'domandeSegrete' => self::DOMANDE_SEGRETE,
        ]);
    }

    public function storePrimoAccesso(Request $request): RedirectResponse
    {
        $request->merge([
            'codice_fiscale' => strtoupper(trim((string) $request->input('codice_fiscale'))),
        ]);

        $validated = $request->validate([
            'codice_fiscale' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'domanda_segreta' => ['required', 'string', Rule::in(self::DOMANDE_SEGRETE)],
            'risposta_segreta' => ['required', 'string', 'min:2', 'max:150'],
        ], [
            'codice_fiscale.required' => 'Inserisci il codice fiscale del bambino.',
            'password.required' => 'Scegli una password.',
            'password.min' => 'La password deve contenere almeno 6 caratteri.',
            'password.confirmed' => 'La conferma password non coincide.',
            'domanda_segreta.required' => 'Seleziona una domanda di sicurezza.',
            'domanda_segreta.in' => 'Seleziona una domanda valida dall\'elenco.',
            'risposta_segreta.required' => 'Inserisci la risposta alla domanda di sicurezza.',
            'risposta_segreta.min' => 'La risposta segreta deve contenere almeno 2 caratteri.',
        ]);

        $bambino = Bambino::query()
            ->where('codice_fiscale', $validated['codice_fiscale'])
            ->first();

        if ($bambino === null) {
            return back()
                ->withInput($request->except(['password', 'password_confirmation', 'risposta_segreta']))
                ->withErrors(['codice_fiscale' => 'Codice fiscale non presente negli archivi del nido.']);
        }

        if ($bambino->haAccessoFamigliaAttivo()) {
            return redirect()
                ->route('famiglia.login')
                ->with('error', 'Questo profilo famiglia è già attivo. Accedi con la tua password o usa il recupero password.');
        }

        $bambino->forceFill([
            'famiglia_password' => Hash::make($validated['password']),
            'famiglia_domanda_segreta' => $validated['domanda_segreta'],
            'famiglia_risposta_segreta' => Hash::make(mb_strtolower(trim($validated['risposta_segreta']))),
            'famiglia_attivata_at' => now(),
        ])->save();

        $request->session()->regenerate();
        $request->session()->put(EnsureFamigliaAuthenticated::SESSION_KEY, $bambino->id);

        return redirect()
            ->route('famiglia.home')
            ->with('success', "Profilo famiglia attivato con successo per {$bambino->nome} {$bambino->cognome}.");
    }

    public function showRecuperoPassword(Request $request): View
    {
        $codiceFiscale = strtoupper(trim((string) $request->query('codice_fiscale', '')));
        $bambino = null;

        if ($codiceFiscale !== '') {
            $bambino = Bambino::query()
                ->where('codice_fiscale', $codiceFiscale)
                ->whereNotNull('famiglia_password')
                ->whereNotNull('famiglia_domanda_segreta')
                ->first();
        }

        return view('famiglia.auth.recupera-password', [
            'codiceFiscale' => $codiceFiscale,
            'bambino' => $bambino,
        ]);
    }

    public function cercaPerRecupero(Request $request): RedirectResponse
    {
        $codiceFiscale = strtoupper(trim((string) $request->input('codice_fiscale')));
        $request->merge(['codice_fiscale' => $codiceFiscale]);

        $validated = $request->validate([
            'codice_fiscale' => ['required', 'string', 'max:255'],
        ], [
            'codice_fiscale.required' => 'Inserisci il codice fiscale del bambino.',
        ]);

        $bambino = Bambino::query()
            ->where('codice_fiscale', $validated['codice_fiscale'])
            ->first();

        if ($bambino === null) {
            return back()
                ->withInput()
                ->withErrors(['codice_fiscale' => 'Nessun bambino trovato con questo codice fiscale.']);
        }

        if (! $bambino->haAccessoFamigliaAttivo() || empty($bambino->famiglia_domanda_segreta)) {
            return redirect()
                ->route('famiglia.primo-accesso', ['codice_fiscale' => $validated['codice_fiscale']])
                ->with('info', 'Il profilo non è ancora stato attivato: completa il primo accesso.');
        }

        return redirect()->route('famiglia.recupero', ['codice_fiscale' => $validated['codice_fiscale']]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->merge([
            'codice_fiscale' => strtoupper(trim((string) $request->input('codice_fiscale'))),
        ]);

        $validated = $request->validate([
            'codice_fiscale' => ['required', 'string', 'max:255'],
            'risposta_segreta' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'risposta_segreta.required' => 'Inserisci la risposta alla domanda di sicurezza.',
            'password.required' => 'Inserisci una nuova password.',
            'password.min' => 'La nuova password deve contenere almeno 6 caratteri.',
            'password.confirmed' => 'La conferma password non coincide.',
        ]);

        $bambino = Bambino::query()
            ->where('codice_fiscale', $validated['codice_fiscale'])
            ->first();

        if ($bambino === null || ! $bambino->haAccessoFamigliaAttivo()) {
            return redirect()
                ->route('famiglia.recupero')
                ->with('error', 'Profilo non trovato o non ancora attivato.');
        }

        $rispostaNormalizzata = mb_strtolower(trim($validated['risposta_segreta']));
        if (! Hash::check($rispostaNormalizzata, (string) $bambino->famiglia_risposta_segreta)) {
            return back()
                ->withErrors(['risposta_segreta' => 'Risposta alla domanda di sicurezza non corretta.']);
        }

        $bambino->forceFill([
            'famiglia_password' => Hash::make($validated['password']),
        ])->save();

        return redirect()
            ->route('famiglia.login')
            ->with('success', 'Password aggiornata con successo. Ora puoi accedere con la nuova password.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(EnsureFamigliaAuthenticated::SESSION_KEY);
        $request->session()->regenerateToken();

        return redirect()
            ->route('famiglia.login')
            ->with('success', 'Disconnessione effettuata.');
    }
}
