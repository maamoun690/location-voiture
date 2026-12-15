<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'voiture_id',
        'client_id',
        'date_debut',
        'date_fin',
        'remise_pourcentage',
        'prix_total',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'remise_pourcentage' => 'decimal:2',
        'prix_total' => 'decimal:2',
    ];

    public function voiture(): BelongsTo
    {
        return $this->belongsTo(Voiture::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}