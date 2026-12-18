<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    public const CODE_MENSUEL = 'mensuel';
    public const CODE_ANNUEL = 'annuel';

    protected $table = 'plans';

    protected $fillable = ['nom', 'code', 'duree_jours', 'prix', 'actif'];

    protected function casts(): array
    {
        return [
            'duree_jours' => 'integer',
            'prix' => 'integer',
            'actif' => 'boolean',
        ];
    }

    public function abonnements(): HasMany
    {
        return $this->hasMany(Abonnement::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }
}