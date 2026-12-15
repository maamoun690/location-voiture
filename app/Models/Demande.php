<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Demande extends Model
{
    protected $fillable = [
        'voiture_id',
        'nom',
        'telephone',
        'cin',
        'date_debut',
        'date_fin',
        'message',
        'statut',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function voiture(): BelongsTo
    {
        return $this->belongsTo(Voiture::class);
    }
}