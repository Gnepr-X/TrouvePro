<?php

namespace Database\Seeders;

use App\Models\Abonnement;
use App\Models\Avis;
use App\Models\Commune;
use App\Models\Metier;
use App\Models\Plan;
use App\Models\Professionnel;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Données de TEST uniquement : à supprimer avant la mise en production.
 * Lancement : php artisan db:seed --class=DemoProfessionnelSeeder
 */
class DemoProfessionnelSeeder extends Seeder
{
    public function run(): void
    {
        $plan = Plan::where('code', Plan::CODE_MENSUEL)->firstOrFail();

        // Quelques clients pour les avis
        $clients = collect(['client1', 'client2', 'client3'])->map(function ($nom) {
            return User::updateOrCreate(
                ['email' => $nom.'@demo.trouvepro.com'],
                [
                    'name' => ucfirst($nom),
                    'password' => 'Client@12345',
                    'role' => User::ROLE_CLIENT,
                    'phone' => '0100000000',
                ]
            );
        });

        // abo : 'actif' | 'expire' | null
        $demo = [
            ['nom' => 'Koffi Plomberie Express', 'metier' => 'plombier', 'commune' => 'cocody', 'tel' => '0707010101',
             'exp' => 8, 'statut' => 'valide', 'abo' => 'actif', 'zones' => ['riviera' => 'bingerville', 'x' => 'marcory'],
             'notes' => [5, 4, 5], 'desc' => 'Dépannage plomberie 7j/7 : fuites, WC, chauffe-eau, installation sanitaire complète.'],

            ['nom' => 'Yao Électricité Pro', 'metier' => 'electricien', 'commune' => 'yopougon', 'tel' => '0505020202',
             'exp' => 12, 'statut' => 'valide', 'abo' => 'actif', 'zones' => ['a' => 'attecoube', 'b' => 'abobo'],
             'notes' => [4, 4], 'desc' => 'Installations électriques, tableaux, dépannage et mise aux normes pour maisons et bureaux.'],

            ['nom' => 'Traoré Maçonnerie', 'metier' => 'macon', 'commune' => 'abobo', 'tel' => '0101030303',
             'exp' => 15, 'statut' => 'valide', 'abo' => 'actif', 'zones' => ['a' => 'anyama'],
             'notes' => [], 'desc' => 'Construction, rénovation, carrelage et finitions. Devis gratuit.'],

            ['nom' => 'Aya Ménage Services', 'metier' => 'femme-de-menage', 'commune' => 'marcory', 'tel' => '0707040404',
             'exp' => 5, 'statut' => 'valide', 'abo' => 'actif', 'zones' => ['a' => 'treichville', 'b' => 'koumassi'],
             'notes' => [5, 5, 4], 'desc' => 'Ménage à domicile, repassage et entretien de bureaux, à la journée ou au mois.'],

            ['nom' => 'N\'Guessan Mécanique Auto', 'metier' => 'mecanicien', 'commune' => 'port-bouet', 'tel' => '0505050505',
             'exp' => 10, 'statut' => 'valide', 'abo' => 'actif', 'zones' => [],
             'notes' => [3], 'desc' => 'Mécanique générale, vidange, freins, diagnostic électronique.'],

            ['nom' => 'Digital Tech Abidjan', 'metier' => 'informaticien', 'commune' => 'plateau', 'tel' => '0707060606',
             'exp' => 7, 'statut' => 'valide', 'abo' => 'actif', 'zones' => ['a' => 'cocody', 'b' => 'marcory'],
             'notes' => [5], 'desc' => 'Maintenance informatique, réseaux, installation de caméras de surveillance.'],

            // --- Ces deux profils ne doivent PAS apparaître dans la recherche ---
            ['nom' => 'TEST Abonnement expiré', 'metier' => 'peintre', 'commune' => 'cocody', 'tel' => '0707070707',
             'exp' => 3, 'statut' => 'valide', 'abo' => 'expire', 'zones' => [],
             'notes' => [], 'desc' => 'Ce profil a un abonnement expiré : il doit rester invisible.'],

            ['nom' => 'TEST Compte en attente', 'metier' => 'jardinier', 'commune' => 'cocody', 'tel' => '0707080808',
             'exp' => 2, 'statut' => 'en_attente', 'abo' => 'actif', 'zones' => [],
             'notes' => [], 'desc' => 'Ce profil n\'est pas encore validé par l\'admin : il doit rester invisible.'],
        ];

        foreach ($demo as $i => $d) {
            $commune = Commune::where('slug', $d['commune'])->firstOrFail();
            $metier = Metier::where('slug', $d['metier'])->firstOrFail();

            $user = User::updateOrCreate(
                ['email' => 'pro'.($i + 1).'@demo.trouvepro.com'],
                [
                    'name' => $d['nom'],
                    'password' => 'Pro@12345',
                    'role' => User::ROLE_PROFESSIONNEL,
                    'phone' => $d['tel'],
                ]
            );

            $pro = Professionnel::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'metier_id' => $metier->id,
                    'commune_id' => $commune->id,
                    'nom_commercial' => $d['nom'],
                    'slug' => Str::slug($d['nom']),
                    'description' => $d['desc'],
                    'telephone' => $d['tel'],
                    'whatsapp' => $d['tel'],
                    'latitude' => $commune->latitude + ($i * 0.002),
                    'longitude' => $commune->longitude + ($i * 0.002),
                    'annees_experience' => $d['exp'],
                    'disponible' => true,
                    'statut' => $d['statut'],
                ]
            );

            // Zones d'intervention
            $zonesIds = Commune::whereIn('slug', array_values($d['zones']))->pluck('id');
            $pro->zones()->sync($zonesIds);

            // Abonnement
            if ($d['abo'] === 'actif') {
                Abonnement::updateOrCreate(
                    ['professionnel_id' => $pro->id],
                    [
                        'plan_id' => $plan->id,
                        'debut_le' => now()->subDays(5),
                        'fin_le' => now()->addDays(25),
                        'statut' => Abonnement::STATUT_ACTIF,
                    ]
                );
            } elseif ($d['abo'] === 'expire') {
                Abonnement::updateOrCreate(
                    ['professionnel_id' => $pro->id],
                    [
                        'plan_id' => $plan->id,
                        'debut_le' => now()->subDays(40),
                        'fin_le' => now()->subDays(10),
                        'statut' => Abonnement::STATUT_EXPIRE,
                    ]
                );
            }

            // Un service d'exemple
            Service::updateOrCreate(
                ['professionnel_id' => $pro->id, 'titre' => 'Intervention à domicile'],
                ['description' => 'Déplacement et devis selon la prestation.', 'prix_indicatif' => 10000]
            );

            // Avis
            foreach ($d['notes'] as $k => $note) {
                Avis::updateOrCreate(
                    ['professionnel_id' => $pro->id, 'user_id' => $clients[$k]->id],
                    ['note' => $note, 'commentaire' => 'Travail sérieux, je recommande.', 'approuve' => true]
                );
            }
        }
    }
}