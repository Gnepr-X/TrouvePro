<?php

namespace App\Http\Controllers\Pro;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    private const MAX_SERVICES = 20;

    public function index(Request $request)
    {
        $pro = $request->attributes->get('professionnel');
        $services = $pro->services()->orderBy('services.created_at')->get();

        return view('pro.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $pro = $request->attributes->get('professionnel');

        if ($pro->services()->count() >= self::MAX_SERVICES) {
            return back()->with('error', 'Vous avez atteint la limite de '.self::MAX_SERVICES.' services.');
        }

        $data = $this->valider($request);

        $pro->services()->create($data);

        return back()->with('success', 'Service ajouté.');
    }

    public function update(Request $request, Service $service)
    {
        $pro = $request->attributes->get('professionnel');
        abort_unless($service->professionnel_id === $pro->id, 404);

        $service->update($this->valider($request));

        return back()->with('success', 'Service mis à jour.');
    }

    public function destroy(Request $request, Service $service)
    {
        $pro = $request->attributes->get('professionnel');
        abort_unless($service->professionnel_id === $pro->id, 404);

        $service->delete();

        return back()->with('success', 'Service supprimé.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'prix_indicatif' => ['nullable', 'integer', 'min:0', 'max:100000000'],
        ]);
    }
}