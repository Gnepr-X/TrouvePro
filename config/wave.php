<?php

return [
    // "simulation" : aucun appel à Wave, page de paiement factice
    // "live" : vrais paiements via l'API Wave
    'mode' => env('WAVE_MODE', 'simulation'),

    'api_url' => env('WAVE_API_URL', 'https://api.wave.com'),
    'api_key' => env('WAVE_API_KEY'),

    // Signature des requêtes sortantes (optionnelle)
    'signing_secret' => env('WAVE_SIGNING_SECRET'),

    // Secret pour vérifier les webhooks entrants
    'webhook_secret' => env('WAVE_WEBHOOK_SECRET'),

    'currency' => 'XOF',
];