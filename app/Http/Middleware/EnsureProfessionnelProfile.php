<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfessionnelProfile
{
    /**
     * Vérifie que le compte professionnel possède bien un profil,
     * et le met à disposition des contrôleurs.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $pro = $request->user()?->professionnel;

        if (! $pro) {
            abort(403, "Aucun profil professionnel n'est associé à ce compte.");
        }

        $request->attributes->set('professionnel', $pro);

        return $next($request);
    }
}