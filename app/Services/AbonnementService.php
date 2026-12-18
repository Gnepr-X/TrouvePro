<?php

namespace App\Services;

use App\Models\Abonnement;
use App\Models\Paiement;
use App\Models\Plan;
use Illuminate\Support\Facades\DB;

class AbonnementService
{
    public function __construct(private WaveService $wave)
    {
    }

    /**
     * Relit le paiement chez Wave et active l'abonnement si le paiement est confirmé.
     * Idempotent : peut être appelé plusieurs fois sans créer de doublon.
     *
     * @return string 'reussi' | 'en_attente' | 'echoue'
     */
    public function verifierEtActiver(Paiement $paiement): string
    {
        if ($paiement->statut === Paiement::STATUT_REUSSI) {
            return 'reussi';
        }

        if ($paiement->statut === Paiement::STATUT_ECHOUE || ! $paiement->wave_checkout_id) {
            return 'echoue';
        }

        $session = $this->wave->recupererSession($paiement);
        $statutWave = $session['payment_status'] ?? 'processing';

        if ($statutWave === 'succeeded') {
            // Contrôles d'intégrité : montant, devise et référence doivent correspondre
            $coherent = (string) ($session['amount'] ?? '') === (string) $paiement->montant
                && ($session['currency'] ?? '') === config('wave.currency')
                && ($session['client_reference'] ?? null) === $paiement->reference;

            if (! $coherent) {
                logger()->critical('Wave : paiement réussi mais données incohérentes', [
                    'reference' => $paiement->reference,
                    'session' => $session,
                ]);

                return 'en_attente';
            }

            $this->activer($paiement, $session);

            return 'reussi';
        }

        if ($statutWave === 'cancelled' || ($session['checkout_status'] ?? '') === 'expired') {
            $paiement->update(['statut' => Paiement::STATUT_ECHOUE]);

            return 'echoue';
        }

        return 'en_attente';
    }

    /**
     * Crée la période d'abonnement. Si un abonnement est encore actif,
     * la nouvelle période commence à sa fin (le renouvellement anticipé ne fait rien perdre).
     */
    private function activer(Paiement $paiement, array $session): void
    {
        DB::transaction(function () use ($paiement, $session) {
            // Verrou : évite une double activation si retour + webhook arrivent en même temps
            $p = Paiement::whereKey($paiement->id)->lockForUpdate()->first();

            if ($p->statut === Paiement::STATUT_REUSSI) {
                return;
            }

            $plan = $p->plan;
            $pro = $p->professionnel;

            $actuel = $pro->abonnements()
                ->where('abonnements.statut', Abonnement::STATUT_ACTIF)
                ->where('abonnements.fin_le', '>', now())
                ->orderByDesc('abonnements.fin_le')
                ->first();

            $debut = $actuel ? $actuel->fin_le->copy() : now();

            $fin = $plan->code === Plan::CODE_ANNUEL
                ? $debut->copy()->addMonthsNoOverflow(12)
                : $debut->copy()->addDays($plan->duree_jours);

            $abonnement = Abonnement::create([
                'professionnel_id' => $pro->id,
                'plan_id' => $plan->id,
                'debut_le' => $debut,
                'fin_le' => $fin,
                'statut' => Abonnement::STATUT_ACTIF,
            ]);

            $p->update([
                'statut' => Paiement::STATUT_REUSSI,
                'paye_le' => now(),
                'abonnement_id' => $abonnement->id,
                'payload' => array_merge($p->payload ?? [], ['wave' => $session]),
            ]);
        });
    }
}