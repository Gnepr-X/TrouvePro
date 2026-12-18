<?php

namespace App\Http\Controllers\Pro;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $pro = $request->attributes->get('professionnel');

        $rendezVous = $pro->rendezVous()
            ->orderByRaw("rendez_vous.statut = 'en_attente' DESC")
            ->orderByDesc('rendez_vous.date_souhaitee')
            ->paginate(15);

        return view('pro.rendez-vous.index', compact('rendezVous'));
    }

    public function update(Request $request, RendezVous $rendezVous)
    {
        $pro = $request->attributes->get('professionnel');
        abort_unless($rendezVous->professionnel_id === $pro->id, 404);

        $data = $request->validate([
            'statut' => ['required', Rule::in([RendezVous::STATUT_CONFIRME, RendezVous::STATUT_REFUSE])],
        ]);

        $rendezVous->update(['statut' => $data['statut']]);

        return back()->with('success', 'Le rendez-vous a été mis à jour.');
    }
}