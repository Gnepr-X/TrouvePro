<?php

namespace Database\Seeders;

use App\Models\Commune;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CommuneSeeder extends Seeder
{
    public function run(): void
    {
        // Coordonnées approximatives du centre de chaque commune
        $communes = [
            ['nom' => 'Abobo',       'latitude' => 5.4167, 'longitude' => -4.0167],
            ['nom' => 'Adjamé',      'latitude' => 5.3667, 'longitude' => -4.0167],
            ['nom' => 'Anyama',      'latitude' => 5.4944, 'longitude' => -4.0517],
            ['nom' => 'Attécoubé',   'latitude' => 5.3333, 'longitude' => -4.0333],
            ['nom' => 'Bingerville', 'latitude' => 5.3556, 'longitude' => -3.8861],
            ['nom' => 'Cocody',      'latitude' => 5.3500, 'longitude' => -3.9833],
            ['nom' => 'Koumassi',    'latitude' => 5.3000, 'longitude' => -3.9500],
            ['nom' => 'Marcory',     'latitude' => 5.3000, 'longitude' => -3.9833],
            ['nom' => 'Plateau',     'latitude' => 5.3225, 'longitude' => -4.0167],
            ['nom' => 'Port-Bouët',  'latitude' => 5.2500, 'longitude' => -3.9333],
            ['nom' => 'Songon',      'latitude' => 5.3167, 'longitude' => -4.2500],
            ['nom' => 'Treichville', 'latitude' => 5.2900, 'longitude' => -4.0000],
            ['nom' => 'Yopougon',    'latitude' => 5.3333, 'longitude' => -4.0833],
        ];

        foreach ($communes as $commune) {
            Commune::updateOrCreate(
                ['slug' => Str::slug($commune['nom'])],
                $commune
            );
        }
    }
}