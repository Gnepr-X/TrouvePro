<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professionnel extends Model
{
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_VALIDE = 'valide';
    public const STATUT_SUSPENDU = 'suspendu';
    public const STATUT_REFUSE = 'refuse';

    protected $table = 'professionnels';

    protected $fillable = [
        'user_id',
        'metier_id',
        'commune_id',
        'nom_commercial',
        'slug',
        'description',
        'telephone',
        'whatsapp',
        'email_contact',
        'adresse',
        'latitude',
        'longitude',
        'annees_experience',
        'photo_profil',
        'disponible',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'disponible' => 'boolean',
            'annees_experience' => 'integer',
        ];
    }

    /* ---------- Relations ---------- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function metier(): BelongsTo
    {
        return $this->belongsTo(Metier::class);
    }

    public function commune(): BelongsTo
    {
        return $this->belongsTo(Commune::class);
    }

    public function zones(): BelongsToMany
    {
        return $this->belongsToMany(Commune::class, 'zones_intervention');
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    public function abonnements(): HasMany
    {
        return $this->hasMany(Abonnement::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    /* ---------- Scopes ---------- */

    /**
     * Profils visibles par les visiteurs :
     * compte validé par l'admin + abonnement actif non expiré.
     */
    public function scopeVisibles(Builder $query): Builder
    {
        return $query
            ->where('professionnels.statut', self::STATUT_VALIDE)
            ->whereHas('abonnements', function (Builder $q) {
                $q->where('abonnements.statut', Abonnement::STATUT_ACTIF)
                  ->where('abonnements.fin_le', '>', now());
            });
    }

    /* ---------- Helpers ---------- */

    public function abonnementActif(): ?Abonnement
    {
        return $this->abonnements()
            ->where('statut', Abonnement::STATUT_ACTIF)
            ->where('fin_le', '>', now())
            ->latest('fin_le')
            ->first();
    }

    public function aAbonnementActif(): bool
    {
        return $this->abonnementActif() !== null;
    }

    public function estValide(): bool
    {
        return $this->statut === self::STATUT_VALIDE;
    }

    public function noteMoyenne(): float
    {
        return round((float) $this->avis()->where('approuve', true)->avg('note'), 1);
    }

    /* ---------- Contacts ---------- */

    /**
     * Convertit un numéro saisi (0707010101, +225 07 07 01 01 01, etc.)
     * en format international sans « + » : 2250707010101.
     */
    public static function formaterNumeroInternational(?string $numero): ?string
    {
        $chiffres = preg_replace('/\D+/', '', (string) $numero);

        if ($chiffres === '') {
            return null;
        }

        if (str_starts_with($chiffres, '00')) {
            $chiffres = substr($chiffres, 2);
        }

        if (strlen($chiffres) >= 11 && str_starts_with($chiffres, '225')) {
            return $chiffres;
        }

        return '225'.$chiffres;
    }

    public function lienAppel(): ?string
    {
        $numero = self::formaterNumeroInternational($this->telephone);

        return $numero ? 'tel:+'.$numero : null;
    }

    public function lienSms(): ?string
    {
        $numero = self::formaterNumeroInternational($this->telephone);

        return $numero ? 'sms:+'.$numero : null;
    }

    /**
     * Lien WhatsApp : utilise le numéro WhatsApp, ou à défaut le téléphone.
     */
    public function lienWhatsapp(?string $message = null): ?string
    {
        $numero = self::formaterNumeroInternational($this->whatsapp ?: $this->telephone);

        if (! $numero) {
            return null;
        }

        return 'https://wa.me/'.$numero.($message ? '?text='.rawurlencode($message) : '');
    }
}