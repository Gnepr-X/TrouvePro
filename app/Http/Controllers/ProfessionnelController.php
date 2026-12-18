<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Professionnel;

class ProfessionnelController extends Controller
{
    public function show(string $slug)
    {
        // Seuls les profils visibles (validés + abonnement actif) sont accessibles
        $pro = Professionnel::visibles()
            ->where('professionnels.slug', $slug)
            ->with(['metier', 'commune', 'zones', 'services', 'photos'])
            ->withCount(['avis as avis_count' => function ($q) {
                $q->where('avis.approuve', true);
            }])
            ->withAvg(['avis as note_moyenne' => function ($q) {
                $q->where('avis.approuve', true);
            }], 'note')
            ->firstOrFail();

        // Avis publiés, paginés (10 par page)
        $avis = $pro->avis()
            ->where('avis.approuve', true)
            ->with('user:id,name')
            ->latest('avis.created_at')
            ->paginate(10, ['*'], 'page_avis')
            ->fragment('avis');

        // Répartition des notes : [5 => 12, 4 => 3, ...]
        $repartition = $pro->avis()
            ->where('avis.approuve', true)
            ->selectRaw('avis.note as note, COUNT(*) as total')
            ->groupBy('avis.note')
            ->pluck('total', 'note');

        // Avis du visiteur connecté (même masqué, pour adapter le formulaire)
        $monAvis = auth()->check()
            ? Avis::where('professionnel_id', $pro->id)->where('user_id', auth()->id())->first()
            : null;

        return view('pros.show', compact('pro', 'avis', 'repartition', 'monAvis'));
    }
}