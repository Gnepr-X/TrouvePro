<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RendezVous extends Model
{
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_CONFIRME = 'confirme';
    public const STATUT_REFUSE = 'refuse';

    protected $table = 'rendez_vous';

    protected $fillable = [
        'professionnel_id',
        'user_id',
        'nom_client',
        'telephone_client',
        'date_souhaitee',
        'message',
        'statut',
    ];

    protected function casts(): array
    {
        return ['date_souhaitee' => 'datetime'];
    }

    public function professionnel(): BelongsTo
    {
        return $this->belongsTo(Professionnel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}