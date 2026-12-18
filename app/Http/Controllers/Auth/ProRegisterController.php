<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Commune;
use App\Models\Metier;
use App\Models\Professionnel;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProRegisterController extends Controller
{
    public function create()
    {
        return view('auth.register-pro', [
            'metiers' => Metier::where('actif', true)->orderBy('nom')->get(),
            'communes' => Commune::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'telephone' => ['required', 'string', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'nom_commercial' => ['required', 'string', 'max:150'],
            'metier_id' => ['required', Rule::exists('metiers', 'id')->where('actif', true)],
            'commune_id' => ['required', 'exists:communes,id'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'telephone.regex' => "Le numéro de téléphone n'est pas valide.",
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_PROFESSIONNEL,
                'phone' => $data['telephone'],
            ]);

            Professionnel::create([
                'user_id' => $user->id,
                'metier_id' => $data['metier_id'],
                'commune_id' => $data['commune_id'],
                'nom_commercial' => $data['nom_commercial'],
                'slug' => $this->slugUnique($data['nom_commercial']),
                'telephone' => $data['telephone'],
                'whatsapp' => $data['telephone'],
                'disponible' => true,
                'statut' => Professionnel::STATUT_EN_ATTENTE,
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pro.abonnement.index')
            ->with('success', 'Votre compte professionnel a été créé. Choisissez un forfait pour accéder à votre espace : votre profil sera visible après validation par l\'administrateur.');
    }

    private function slugUnique(string $nom): string
    {
        $base = Str::slug($nom) ?: 'pro';
        $slug = $base;
        $i = 2;

        while (Professionnel::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}