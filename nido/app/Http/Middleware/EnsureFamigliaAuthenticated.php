<?php

namespace App\Http\Middleware;

use App\Models\Bambino;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFamigliaAuthenticated
{
    public const SESSION_KEY = 'famiglia_bambino_id';

    public function handle(Request $request, Closure $next): Response
    {
        $bambinoId = $request->session()->get(self::SESSION_KEY);

        if (! $bambinoId) {
            return redirect()
                ->route('famiglia.login')
                ->with('error', 'Effettua l\'accesso per consultare l\'Area Famiglie.');
        }

        $bambino = Bambino::query()->find($bambinoId);

        if ($bambino === null || ! $bambino->haAccessoFamigliaAttivo()) {
            $request->session()->forget(self::SESSION_KEY);

            return redirect()
                ->route('famiglia.login')
                ->with('error', 'Sessione non valida. Effettua nuovamente l\'accesso.');
        }

        $request->attributes->set('famiglia_bambino', $bambino);

        return $next($request);
    }
}
