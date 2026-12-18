<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Professionnel;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    /**
     * Sert de point de retour après connexion : un visiteur qui clique sur
     * « Donner mon avis » passe par la connexion puis revient ici,
     * et on le renvoie sur le formulaire de la fiche.
     */
    public function rediriger(string $slug)
    {
        return redirect()->to(route('pros.show', $slug).'#donner-avis');
    }

    /**
     * Crée l'avis du client, ou met à jour celui qu'il a déjà posté.
     */
    public function store(Request $request, string $slug)
    {
        $pro = Professionnel::visibles()
            ->where('professionnels.slug', $slug)
            ->firstOrFail();

        $data = $request->validate([
            'note' => ['required', 'integer', 'between:1,5'],
            'commentaire' => [
                'nullable',
                'string',
                'max:1000',
                'not_regex:/(https?:\/\/|www\.)/i',
            ],
        ], [
            'note.required' => 'Veuillez choisir une note de 1 à 5 étoiles.',
            'note.integer' => 'La note choisie est invalide.',
            'note.between' => 'La note doit être comprise entre 1 et 5 étoiles.',
            'commentaire.not_regex' => 'Les liens ne sont pas autorisés dans les avis.',
        ]);

        $utilisateur = $request->user();

        $existant = Avis::where('professionnel_id', $pro->id)
            ->where('user_id', $utilisateur->id)
            ->first();

        // Un avis masqué par la modération ne peut plus être modifié
        if ($existant && ! $existant->approuve) {
            return redirect()
                ->to(route('pros.show', $pro->slug).'#avis')
                ->with('error', 'Votre avis a été masqué par la modération : il ne peut plus être modifié.');
        }

        Avis::updateOrCreate(
            [
                'professionnel_id' => $pro->id,
                'user_id' => $utilisateur->id,
            ],
            [
                'note' => $data['note'],
                'commentaire' => $data['commentaire'] ?? null,
                'approuve' => true,
            ]
        );

        return redirect()
            ->to(route('pros.show', $pro->slug).'#avis')
            ->with('success', $existant ? 'Votre avis a été mis à jour.' : 'Merci ! Votre avis a été publié.');
    }

    /**
     * Supprime l'avis du client connecté.
     */
    public function destroy(Request $request, string $slug)
    {
        $pro = Professionnel::visibles()
            ->where('professionnels.slug', $slug)
            ->firstOrFail();

        $avis = Avis::where('professionnel_id', $pro->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $avis) {
            return redirect()->to(route('pros.show', $pro->slug).'#avis');
        }

        // Empêche de contourner la modération en supprimant puis en reposant un avis masqué
        if (! $avis->approuve) {
            return redirect()
                ->to(route('pros.show', $pro->slug).'#avis')
                ->with('error', 'Votre avis a été masqué par la modération : il ne peut pas être supprimé.');
        }

        $avis->delete();

        return redirect()
            ->to(route('pros.show', $pro->slug).'#avis')
            ->with('success', 'Votre avis a été supprimé.');
    }
}