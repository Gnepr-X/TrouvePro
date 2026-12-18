<?php

namespace App\Http\Controllers\Pro;

use App\Http\Controllers\Controller;
use App\Models\Commune;
use App\Models\Metier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $pro = $request->attributes->get('professionnel');

        return view('pro.profil.edit', [
            'pro' => $pro,
            'metiers' => Metier::where('actif', true)->orderBy('nom')->get(),
            'communes' => Commune::orderBy('nom')->get(),
            'zonesIds' => $pro->zones()->pluck('communes.id')->all(),
        ]);
    }

    public function update(Request $request)
    {
        $pro = $request->attributes->get('professionnel');

        $data = $request->validate([
            'nom_commercial' => ['required', 'string', 'max:150'],
            'metier_id' => ['required', Rule::exists('metiers', 'id')->where('actif', true)],
            'commune_id' => ['required', 'exists:communes,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'telephone' => ['required', 'string', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'whatsapp' => ['nullable', 'string', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'email_contact' => ['nullable', 'email', 'max:255'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'annees_experience' => ['nullable', 'integer', 'between:0,80'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'zones' => ['nullable', 'array'],
            'zones.*' => ['integer', 'exists:communes,id'],
        ], [
            'telephone.regex' => "Le numéro de téléphone n'est pas valide.",
            'whatsapp.regex' => "Le numéro WhatsApp n'est pas valide.",
        ]);

        // Position : les deux coordonnées ou aucune
        $latitude = $data['latitude'] ?? null;
        $longitude = $data['longitude'] ?? null;
        if ($latitude === null || $longitude === null) {
            $latitude = null;
            $longitude = null;
        }

        $attributs = [
            'nom_commercial' => $data['nom_commercial'],
            'metier_id' => $data['metier_id'],
            'commune_id' => $data['commune_id'],
            'description' => $data['description'] ?? null,
            'telephone' => $data['telephone'],
            'whatsapp' => $data['whatsapp'] ?? null,
            'email_contact' => $data['email_contact'] ?? null,
            'adresse' => $data['adresse'] ?? null,
            'annees_experience' => $data['annees_experience'] ?? null,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'disponible' => $request->boolean('disponible'),
        ];

        if ($request->hasFile('photo_profil')) {
            if ($pro->photo_profil) {
                Storage::disk('public')->delete($pro->photo_profil);
            }
            $attributs['photo_profil'] = $request->file('photo_profil')->store('profils', 'public');
        }

        $pro->update($attributs);
        $pro->zones()->sync($data['zones'] ?? []);

        return redirect()->route('pro.profil.edit')->with('success', 'Votre profil a été mis à jour.');
    }
}