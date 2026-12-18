<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Photo extends Model
{
    protected $table = 'photos';

    protected $fillable = ['professionnel_id', 'chemin', 'legende'];

    public function professionnel(): BelongsTo
    {
        return $this->belongsTo(Professionnel::class);
    }
}