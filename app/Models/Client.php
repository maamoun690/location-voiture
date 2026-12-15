<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'nom',
        'telephone',
        'cin',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeParCin($query, $cin)
    {
        $cin = strtoupper(preg_replace('/\s+/', '', (string) $cin));

        return $query->whereRaw("UPPER(REPLACE(cin, ' ', '')) = ?", [$cin]);
    }

    public function scopeParTelephone($query, $tel)
    {
        $chiffres = substr(preg_replace('/\D/', '', (string) $tel), -8);

        return $query->whereRaw("REPLACE(REPLACE(REPLACE(telephone, ' ', ''), '-', ''), '.', '') LIKE ?", ['%' . $chiffres]);
    }
}