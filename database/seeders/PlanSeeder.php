<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        // Prix provisoires en FCFA : à ajuster selon ta tarification
        Plan::updateOrCreate(
            ['code' => Plan::CODE_MENSUEL],
            [
                'nom' => 'Forfait mensuel',
                'duree_jours' => 30,
                'prix' => 5000,
                'actif' => true,
            ]
        );

        Plan::updateOrCreate(
            ['code' => Plan::CODE_ANNUEL],
            [
                'nom' => 'Forfait annuel',
                'duree_jours' => 365,
                'prix' => 50000,
                'actif' => true,
            ]
        );
    }
}