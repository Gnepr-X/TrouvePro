<?php

namespace App\Http\Controllers\Pro;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Plan;
use App\Models\Professionnel;
use App\Services\AbonnementService;
use App\Services\WaveService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class AbonnementController extends Controller
{
    public function __construct(
        private WaveService $wave,
        private AbonnementService $abonnements
    ) {
    }

    public function index(Request $request)
    {
        $pro = $request->attributes->get('professionnel');

        return view('pro.abonnement.index', [
            'pro' => $pro,
            'plans' => Plan::where('actif', true)->orderBy('duree_jours')->get(),
            'abonnement' => $pro->abonnementActif(),
            'paiements' => $pro->paiements()->with('plan')->latest('paiements.created_at')->limit(15)->get(),
            'simulation' => $this->wave->estSimulation(),
        ]);
    }

    /**
     * Crée le paiement et redirige vers Wave.
     */
    public function payer(Request $request)
    {
        $pro = $request->attributes->get('professionnel');

        if (in_array($pro->statut, [Professionnel::STATUT_SUSPENDU, Professionnel::STATUT_REFUSE], true)) {
            return back()->with('error', "Votre compte ne permet pas de souscrire un abonnement. Contactez l'administration.");
        }

        $data = $request->validate([
            'plan_id' => ['required', Rule::exists('plans', 'id')->where('actif', true)],
        ]);

        $plan = Plan::findOrFail($data['plan_id']);

        $paiement = Paiement::create([
            'professionnel_id' => $pro->id,
            'plan_id' => $plan->id,
            'montant' => $plan->prix,
            'fournisseur' => 'wave',
            'reference' => 'TP-'.strtoupper(Str::random(12)),
            'statut' => Paiement::STATUT_EN_ATTENTE,
        ]);

        try {
            $session = $this->wave->creerCheckout(
                $paiement,
                route('pro.abonnement.retour', $paiement->reference),
                route('pro.abonnement.erreur', $paiement->reference)
            );
        } catch (RuntimeException $e) {
            report($e);
            $paiement->update([
                'statut' => Paiement::STATUT_ECHOUE,
                'payload' => ['erreur' => $e->getMessage()],
            ]);

            return back()->with('error', config('app.debug')
                ? $e->getMessage()
                : "Impossible de lancer le paiement Wave pour le moment. Réessayez ou contactez l'administration.");
        }

        $paiement->update(['wave_checkout_id' => $session['id']]);

        return redirect()->away($session['wave_launch_url']);
    }

    /**
     * Adresse de retour de Wave (succès ou erreur) et bouton « Vérifier mon paiement ».
     * On ne fait jamais confiance à l'adresse : l'état est relu chez Wave.
     */
    public function retour(Request $request, string $reference)
    {
        $pro = $request->attributes->get('professionnel');
        $paiement = $this->trouver($pro, $reference);

        try {
            $resultat = $this->abonnements->verifierEtActiver($paiement);
        } catch (RuntimeException $e) {
            report($e);

            return redirect()->route('pro.abonnement.index')->with(
                'error',
                "Impossible de vérifier le paiement auprès de Wave pour le moment. Réessayez dans un instant avec « Vérifier mon paiement »."
            );
        }

        $paiement->refresh()->load('abonnement');

        return match ($resultat) {
            'reussi' => redirect()->route('pro.abonnement.index')->with(
                'success',
                "Paiement confirmé ! Votre abonnement est actif jusqu'au ".$paiement->abonnement->fin_le->format('d/m/Y').'.'
            ),
            'echoue' => redirect()->route('pro.abonnement.index')->with(
                'error',
                'Le paiement a échoué ou a expiré. Vous pouvez réessayer.'
            ),
            default => $request->routeIs('pro.abonnement.erreur')
                ? redirect()->route('pro.abonnement.index')->with(
                    'error',
                    "Le paiement n'a pas abouti pour le moment. Vous pouvez réessayer ou utiliser « Vérifier mon paiement »."
                )
                : redirect()->route('pro.abonnement.index')->with(
                    'success',
                    'Paiement en cours de traitement. Cliquez sur « Vérifier mon paiement » dans quelques instants.'
                ),
        };
    }

    public function verifier(Request $request, string $reference)
    {
        return $this->retour($request, $reference);
    }

    /* ---------- Simulation (mode test uniquement) ---------- */

    public function simulation(Request $request, string $reference)
    {
        abort_unless($this->wave->estSimulation(), 404);

        $pro = $request->attributes->get('professionnel');
        $paiement = $this->trouver($pro, $reference)->load('plan');

        if ($paiement->statut !== Paiement::STATUT_EN_ATTENTE) {
            return redirect()->route('pro.abonnement.index');
        }

        return view('pro.abonnement.simulation', compact('paiement'));
    }

    public function simulationConfirmer(Request $request, string $reference)
    {
        abort_unless($this->wave->estSimulation(), 404);

        $pro = $request->attributes->get('professionnel');
        $paiement = $this->trouver($pro, $reference);

        $data = $request->validate([
            'resultat' => ['required', Rule::in(['reussi', 'echec'])],
        ]);

        $paiement->update([
            'payload' => array_merge($paiement->payload ?? [], [
                'simulation' => true,
                'sim_status' => $data['resultat'] === 'reussi' ? 'succeeded' : 'cancelled',
            ]),
        ]);

        return redirect()->route('pro.abonnement.retour', $paiement->reference);
    }

    private function trouver(Professionnel $pro, string $reference): Paiement
    {
        return Paiement::where('reference', $reference)
            ->where('professionnel_id', $pro->id)
            ->firstOrFail();
    }
}