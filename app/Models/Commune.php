<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commune extends Model
{
    protected $table = 'communes';

    protected $fillable = ['nom', 'slug', 'latitude', 'longitude'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function professionnels(): HasMany
    {
        return $this->hasMany(Professionnel::class);
    }

    public function professionnelsIntervenants(): BelongsToMany
    {
        return $this->belongsToMany(Professionnel::class, 'zones_intervention');
    }
}