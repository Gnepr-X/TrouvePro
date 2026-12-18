<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Metier extends Model
{
    protected $table = 'metiers';

    protected $fillable = ['nom', 'slug', 'icone', 'actif'];

    protected function casts(): array
    {
        return ['actif' => 'boolean'];
    }

    public function professionnels(): HasMany
    {
        return $this->hasMany(Professionnel::class);
    }
}