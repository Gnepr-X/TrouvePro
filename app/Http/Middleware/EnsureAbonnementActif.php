<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAbonnementActif
{
    /**
     * Bloque l'espace professionnel tant que le pro n'a pas d'abonnement actif.
     * À utiliser après le middleware « pro.profil ».
     */
    public function handle(Request $request, Closure $next): Response
    {
        $pro = $request->attributes->get('professionnel') ?? $request->user()?->professionnel;

        if (! $pro) {
            abort(403, "Aucun profil professionnel n'est associé à ce compte.");
        }

        if ($pro->aAbonnementActif()) {
            return $next($request);
        }

        $message = $pro->abonnements()->exists()
            ? 'Votre abonnement a expiré. Renouvelez-le pour retrouver l\'accès à votre espace et la visibilité de votre profil.'
            : 'Souscrivez un abonnement pour accéder à votre espace professionnel et rendre votre profil visible.';

        if ($request->expectsJson()) {
            abort(403, $message);
        }

        return redirect()->route('pro.abonnement.index')->with('error', $message);
    }
}