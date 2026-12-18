<?php

namespace App\Services;

use App\Models\Paiement;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class WaveService
{
    public function estSimulation(): bool
    {
        return config('wave.mode') !== 'live';
    }

    /**
     * Crée la session de paiement et renvoie ['id' => ..., 'wave_launch_url' => ...].
     */
    public function creerCheckout(Paiement $paiement, string $urlSucces, string $urlErreur): array
    {
        if ($this->estSimulation()) {
            return [
                'id' => 'sim-'.Str::lower(Str::random(12)),
                'wave_launch_url' => route('pro.abonnement.simulation', $paiement->reference),
            ];
        }

        $this->verifierConfiguration();

        foreach ([$urlSucces, $urlErreur] as $url) {
            if (! str_starts_with($url, 'https://')) {
                throw new RuntimeException(
                    "Wave exige des URL de retour en HTTPS. Vérifiez APP_URL (actuellement : ".config('app.url').')'
                );
            }
        }

        $corps = json_encode([
            'amount' => (string) $paiement->montant,
            'currency' => config('wave.currency'),
            'client_reference' => $paiement->reference,
            'success_url' => $urlSucces,
            'error_url' => $urlErreur,
        ], JSON_UNESCAPED_SLASHES);

        $reponse = $this->requete('POST', '/v1/checkout/sessions', $corps);

        if (! $reponse->successful() || empty($reponse->json('id')) || empty($reponse->json('wave_launch_url'))) {
            logger()->error('Wave : création de session échouée', [
                'status' => $reponse->status(),
                'body' => $reponse->body(),
                'reference' => $paiement->reference,
            ]);
            throw new RuntimeException('Impossible de créer la session de paiement Wave.');
        }

        return [
            'id' => $reponse->json('id'),
            'wave_launch_url' => $reponse->json('wave_launch_url'),
        ];
    }

    /**
     * Relit l'état de la session auprès de Wave (ou de la simulation).
     */
    public function recupererSession(Paiement $paiement): array
    {
        if ($this->estSimulation()) {
            $statut = $paiement->payload['sim_status'] ?? 'processing';

            return [
                'id' => $paiement->wave_checkout_id,
                'amount' => (string) $paiement->montant,
                'currency' => config('wave.currency'),
                'client_reference' => $paiement->reference,
                'payment_status' => $statut,
                'checkout_status' => match ($statut) {
                    'succeeded' => 'complete',
                    'cancelled' => 'expired',
                    default => 'open',
                },
            ];
        }

        $this->verifierConfiguration();

        $reponse = $this->requete('GET', '/v1/checkout/sessions/'.$paiement->wave_checkout_id);

        if (! $reponse->successful()) {
            logger()->error('Wave : lecture de session échouée', [
                'status' => $reponse->status(),
                'body' => $reponse->body(),
                'reference' => $paiement->reference,
            ]);
            throw new RuntimeException('Impossible de lire la session Wave.');
        }

        return $reponse->json();
    }

    private function verifierConfiguration(): void
    {
        if (empty(config('wave.api_key'))) {
            throw new RuntimeException("La clé API Wave n'est pas configurée (WAVE_API_KEY).");
        }
    }

    private function requete(string $methode, string $chemin, string $corps = ''): Response
    {
        $entetes = ['Authorization' => 'Bearer '.config('wave.api_key')];

        // Signature optionnelle : HMAC-SHA256 de (timestamp + corps brut)
        if (config('wave.signing_secret')) {
            $timestamp = time();
            $signature = hash_hmac('sha256', $timestamp.$corps, config('wave.signing_secret'));
            $entetes['Wave-Signature'] = 't='.$timestamp.',v1='.$signature;
        }

        $client = Http::baseUrl(rtrim(config('wave.api_url'), '/'))
            ->withHeaders($entetes)
            ->acceptJson()
            ->timeout(10);

        try {
            return $methode === 'POST'
                ? $client->withBody($corps, 'application/json')->post($chemin)
                : $client->get($chemin);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Connexion à Wave impossible.', 0, $e);
        }
    }
}