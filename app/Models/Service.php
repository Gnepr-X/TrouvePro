<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = ['professionnel_id', 'titre', 'description', 'prix_indicatif'];

    public function professionnel(): BelongsTo
    {
        return $this->belongsTo(Professionnel::class);
    }
}