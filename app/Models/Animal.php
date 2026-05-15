<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Animal extends Model
{
    protected $fillable = ['arete', 'nombre', 'rancho_id', 'raza'];

    public function registrosPeso(): HasMany
    {
        return $this->hasMany(RegistroPeso::class);
    }

    public function rancho(): BelongsTo
    {
        return $this->belongsTo(Rancho::class);
    }
}
