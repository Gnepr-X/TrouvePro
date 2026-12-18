<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_REUSSI = 'reussi';
    public const STATUT_ECHOUE = 'echoue';

    protected $table = 'paiements';

    protected $fillable = [
        'professionnel_id',
        'plan_id',
        'abonnement_id',
        'montant',
        'fournisseur',
        'reference',
        'wave_checkout_id',
        'statut',
        'paye_le',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'integer',
            'paye_le' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function professionnel(): BelongsTo
    {
        return $this->belongsTo(Professionnel::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function abonnement(): BelongsTo
    {
        return $this->belongsTo(Abonnement::class);
    }
}