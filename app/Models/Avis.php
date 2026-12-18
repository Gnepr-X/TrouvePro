<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{
    protected $table = 'avis';

    protected $fillable = ['professionnel_id', 'user_id', 'note', 'commentaire', 'approuve'];

    protected function casts(): array
    {
        return [
            'note' => 'integer',
            'approuve' => 'boolean',
        ];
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