<?php

namespace App\Http\Controllers;

use App\Models\Commune;
use App\Models\Metier;
use App\Models\Professionnel;

class HomeController extends Controller
{
    public function index()
    {
        $metiers = Metier::where('actif', true)
            ->withCount(['professionnels as pros_count' => function ($query) {
                $query->visibles();
            }])
            ->orderBy('nom')
            ->get();

        $communes = Commune::orderBy('nom')->get();

        $stats = [
            'professionnels' => Professionnel::visibles()->count(),
            'metiers' => $metiers->count(),
            'communes' => $communes->count(),
        ];

        return view('home', compact('metiers', 'communes', 'stats'));
    }
}