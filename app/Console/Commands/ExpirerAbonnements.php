<?php

namespace App\Console\Commands;

use App\Models\Abonnement;
use Illuminate\Console\Command;

class ExpirerAbonnements extends Command
{
    protected $signature = 'abonnements:expirer';

    protected $description = 'Marque comme expirés les abonnements dont la date de fin est dépassée';

    public function handle(): int
    {
        $nombre = Abonnement::where('statut', Abonnement::STATUT_ACTIF)
            ->where('fin_le', '<=', now())
            ->update(['statut' => Abonnement::STATUT_EXPIRE]);

        $this->info($nombre.' abonnement(s) expiré(s).');

        return self::SUCCESS;
    }
}