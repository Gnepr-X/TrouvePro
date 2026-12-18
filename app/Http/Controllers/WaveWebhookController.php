<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Services\AbonnementService;
use Illuminate\Http\Request;
use Throwable;

class WaveWebhookController extends Controller
{
    public function __invoke(Request $request, AbonnementService $abonnements)
    {
        // Corps BRUT : la signature se calcule sur le texte exact reçu (ne pas le re-encoder)
        $brut = $request->getContent();

        if (! $this->authentique($request, $brut)) {
            return response('Invalid signature', 401);
        }

        $evenement = json_decode($brut, true);

        if (! is_array($evenement)) {
            return response('Bad request', 400);
        }

        // On ne traite que les paiements réussis ; les autres événements sont acquittés
        if (($evenement['type'] ?? '') !== 'checkout.session.completed') {
            return response('OK', 200);
        }

        $sessionId = $evenement['data']['id'] ?? null;
        $paiement = $sessionId ? Paiement::where('wave_checkout_id', $sessionId)->first() : null;

        if (! $paiement) {
            return response('OK', 200);
        }

        try {
            // Relit la session chez Wave avant d'activer (idempotent : gère les doublons)
            $abonnements->verifierEtActiver($paiement);
        } catch (Throwable $e) {
            report($e);

            // Un code d'erreur déclenche une nouvelle tentative de Wave
            return response('Error', 500);
        }

        return response('OK', 200);
    }

    private function authentique(Request $request, string $brut): bool
    {
        $secret = config('wave.webhook_secret');

        if (empty($secret)) {
            return false;
        }

        // Stratégie « Signing Secret » : Wave-Signature: t=...,v1=...
        $entete = $request->header('Wave-Signature');

        if ($entete) {
            $timestamp = null;
            $signatures = [];

            foreach (explode(',', $entete) as $partie) {
                [$cle, $valeur] = array_pad(explode('=', trim($partie), 2), 2, '');

                if ($cle === 't') {
                    $timestamp = $valeur;
                } elseif ($cle === 'v1') {
                    $signatures[] = $valeur;
                }
            }

            if (! $timestamp || ! ctype_digit($timestamp) || abs(time() - (int) $timestamp) > 300) {
                return false;
            }

            $attendue = hash_hmac('sha256', $timestamp.$brut, $secret);

            foreach ($signatures as $signature) {
                if (hash_equals($attendue, $signature)) {
                    return true;
                }
            }

            return false;
        }

        // Stratégie « Shared Secret » : Authorization: Bearer <secret>
        $jeton = $request->bearerToken();

        return $jeton !== null && hash_equals($secret, $jeton);
    }
}