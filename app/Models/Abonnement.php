<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Abonnement extends Model
{
    public const STATUT_ACTIF = 'actif';
    public const STATUT_EXPIRE = 'expire';

    protected $table = 'abonnements';

    protected $fillable = [
        'professionnel_id',
        'plan_id',
        'debut_le',
        'fin_le',
        'statut',
        'rappel_envoye_le',
    ];

    protected function casts(): array
    {
        return [
            'debut_le' => 'datetime',
            'fin_le' => 'datetime',
            'rappel_envoye_le' => 'datetime',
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

    public function scopeActifs(Builder $query): Builder
    {
        return $query->where('abonnements.statut', self::STATUT_ACTIF)
                     ->where('abonnements.fin_le', '>', now());
    }

    public function estActif(): bool
    {
        return $this->statut === self::STATUT_ACTIF && $this->fin_le->isFuture();
    }

    public function joursRestants(): int
    {
        return $this->fin_le->isFuture() ? (int) now()->diffInDays($this->fin_le) : 0;
    }
}