<?php

namespace App\Http\Controllers\Pro;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pro = $request->attributes->get('professionnel');
        $pro->load(['metier', 'commune']);

        $abonnement = $pro->abonnementActif();

        $stats = [
            'rdv_en_attente' => $pro->rendezVous()->where('statut', RendezVous::STATUT_EN_ATTENTE)->count(),
            'services' => $pro->services()->count(),
            'photos' => $pro->photos()->count(),
            'avis' => $pro->avis()->where('approuve', true)->count(),
            'note' => $pro->noteMoyenne(),
        ];

        $visible = $pro->estValide() && $abonnement !== null;

        return view('pro.dashboard', compact('pro', 'abonnement', 'stats', 'visible'));
    }
}