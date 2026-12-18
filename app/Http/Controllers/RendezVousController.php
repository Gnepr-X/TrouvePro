<?php

namespace App\Http\Controllers;

use App\Models\Professionnel;
use App\Models\RendezVous;
use Illuminate\Http\Request;

class RendezVousController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $pro = Professionnel::visibles()
            ->where('professionnels.slug', $slug)
            ->firstOrFail();

        $data = $request->validate([
            'nom_client' => ['required', 'string', 'max:100'],
            'telephone_client' => ['required', 'string', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'date_souhaitee' => ['required', 'date', 'after:now'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'telephone_client.regex' => 'Le numéro de téléphone n\'est pas valide.',
            'date_souhaitee.after' => 'La date souhaitée doit être dans le futur.',
        ]);

        RendezVous::create([
            'professionnel_id' => $pro->id,
            'user_id' => $request->user()?->id,
            'nom_client' => $data['nom_client'],
            'telephone_client' => $data['telephone_client'],
            'date_souhaitee' => $data['date_souhaitee'],
            'message' => $data['message'] ?? null,
            'statut' => RendezVous::STATUT_EN_ATTENTE,
        ]);

        return redirect()
            ->to(route('pros.show', $pro->slug).'#rendez-vous')
            ->with('success', 'Votre demande de rendez-vous a bien été envoyée à '.$pro->nom_commercial.'. Il vous contactera pour confirmer.');
    }
}