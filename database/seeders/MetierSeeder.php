<?php

namespace Database\Seeders;

use App\Models\Metier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MetierSeeder extends Seeder
{
    public function run(): void
    {
        $metiers = [
            'Plombier',
            'Maçon',
            'Menuisier',
            'Peintre',
            'Mécanicien',
            'Femme de ménage',
            'Charpentier',
            'Jardinier',
            'Staffeur',
            'Électricien',
            'Informaticien',
            'Vulcanisateur',
        ];

        foreach ($metiers as $nom) {
            Metier::updateOrCreate(
                ['slug' => Str::slug($nom)],
                ['nom' => $nom, 'actif' => true]
            );
        }
    }
}