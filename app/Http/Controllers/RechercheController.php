<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\Metier;
use App\Models\Professionnel;
use Illuminate\Http\Request;

class RechercheController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'metier' => ['nullable', 'string', 'max:100'],
            'commune' => ['nullable', 'string', 'max:100'],
        ]);

        $metiers = Metier::where('actif', true)->orderBy('nom')->get();
        $communes = Commune::orderBy('nom')->get();

        // Un slug inconnu est simplement ignoré
        $metierSelectionne = $request->filled('metier')
            ? $metiers->firstWhere('slug', $request->query('metier'))
            : null;

        $communeSelectionnee = $request->filled('commune')
            ? $communes->firstWhere('slug', $request->query('commune'))
            : null;

        /*
        |----------------------------------------------------------------------
        | Point de référence pour le tri par distance
        |----------------------------------------------------------------------
        | 1) Position GPS du visiteur (paramètres lat / lng)
        | 2) Sinon, centre de la commune choisie
        | 3) Sinon, pas de tri par distance
        */
        $lat = null;
        $lng = null;
        $modeTri = null;

        $latParam = $request->query('lat');
        $lngParam = $request->query('lng');

        if (is_numeric($latParam) && is_numeric($lngParam)
            && $latParam >= -90 && $latParam <= 90
            && $lngParam >= -180 && $lngParam <= 180) {
            $lat = (float) $latParam;
            $lng = (float) $lngParam;
            $modeTri = 'gps';
        } elseif ($communeSelectionnee && $communeSelectionnee->latitude && $communeSelectionnee->longitude) {
            $lat = $communeSelectionnee->latitude;
            $lng = $communeSelectionnee->longitude;
            $modeTri = 'commune';
        }

        $query = Professionnel::visibles()
            ->select('professionnels.*')
            ->with(['metier', 'commune']);

        /*
        | Distance en km (formule de Haversine).
        | Si le pro n'a pas de coordonnées, on utilise celles de sa commune.
        */
        if ($modeTri) {
            $query->join('communes as commune_base', 'commune_base.id', '=', 'professionnels.commune_id');

            $latCol = 'COALESCE(professionnels.latitude, commune_base.latitude)';
            $lngCol = 'COALESCE(professionnels.longitude, commune_base.longitude)';

            $query->selectRaw(
                "(6371 * ACOS(LEAST(1, GREATEST(-1,
                    COS(RADIANS(?)) * COS(RADIANS({$latCol}))
                    * COS(RADIANS({$lngCol}) - RADIANS(?))
                    + SIN(RADIANS(?)) * SIN(RADIANS({$latCol}))
                )))) AS distance_km",
                [$lat, $lng, $lat]
            );
        }

        $query->withCount(['avis as avis_count' => function ($q) {
            $q->where('avis.approuve', true);
        }])->withAvg(['avis as note_moyenne' => function ($q) {
            $q->where('avis.approuve', true);
        }], 'note');

        if ($metierSelectionne) {
            $query->where('professionnels.metier_id', $metierSelectionne->id);
        }

        if ($communeSelectionnee) {
            // Basé dans la commune OU intervient dans la commune
            $query->where(function ($q) use ($communeSelectionnee) {
                $q->where('professionnels.commune_id', $communeSelectionnee->id)
                  ->orWhereHas('zones', function ($z) use ($communeSelectionnee) {
                      $z->where('communes.id', $communeSelectionnee->id);
                  });
            });
        }

        if ($modeTri) {
            $query->orderByRaw('distance_km IS NULL')
                  ->orderBy('distance_km')
                  ->orderByRaw('note_moyenne IS NULL')
                  ->orderByDesc('note_moyenne');
        } else {
            $query->orderByDesc('professionnels.disponible')
                  ->orderByRaw('note_moyenne IS NULL')
                  ->orderByDesc('note_moyenne');
        }

        $professionnels = $query
            ->orderBy('professionnels.nom_commercial')
            ->paginate(12)
            ->withQueryString();

        return view('recherche.index', compact(
            'professionnels',
            'metiers',
            'communes',
            'metierSelectionne',
            'communeSelectionnee',
            'modeTri',
            'lat',
            'lng'
        ));
    }
}