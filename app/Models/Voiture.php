<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Voiture extends Model
{
    protected $fillable = [
        'marque', 'modele', 'immatriculation', 'prix_par_jour', 'photo', 'disponible',
        'annee', 'carburant', 'boite', 'places', 'portes', 'bagages', 'climatisation',
        'couleur', 'puissance', 'kilometrage', 'km_inclus', 'etat', 'dernier_entretien',
        'caution', 'options', 'description',
    ];

    protected $casts = [
        'prix_par_jour' => 'decimal:2',
        'disponible' => 'boolean',
        'climatisation' => 'boolean',
        'dernier_entretien' => 'date',
        'caution' => 'decimal:2',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('images/voitures/' . $this->photo) : null;
    }

    public function optionsListe(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', (string) $this->options))));
    }

    // Fiche technique pour le site public (les champs vides ne sont pas affiches)
    public function fiche(): array
    {
        $etats = ['excellent' => 'Excellent', 'tres_bon' => "Tr\u{e8}s bon", 'bon' => 'Bon', 'correct' => 'Correct'];

        $lignes = array_filter([
            "Ann\u{e9}e" => $this->annee,
            'Carburant' => $this->carburant,
            "Bo\u{ee}te" => $this->boite,
            'Places' => $this->places,
            'Portes' => $this->portes,
            'Bagages' => $this->bagages !== null ? $this->bagages . ' valise(s)' : null,
            'Climatisation' => $this->climatisation === null ? null : ($this->climatisation ? 'Oui' : 'Non'),
            'Couleur' => $this->couleur,
            'Puissance' => $this->puissance,
            "Kilom\u{e9}trage" => $this->kilometrage !== null ? number_format($this->kilometrage, 0, ',', ' ') . ' km' : null,
            'Km inclus' => $this->km_inclus,
            'Dernier entretien' => $this->dernier_entretien?->format('d/m/Y'),
            'Caution' => $this->caution !== null ? number_format((float) $this->caution, 0, ',', ' ') . ' DT' : null,
        ], fn ($v) => $v !== null && $v !== '');

        return [
            'lignes' => $lignes,
            'etat' => $etats[$this->etat] ?? null,
            'etat_cle' => isset($etats[$this->etat]) ? $this->etat : null,
            'options' => $this->optionsListe(),
            'description' => $this->description,
        ];
    }

    public function estLibre(string $debut, string $fin, ?int $ignorerReservationId = null): bool
    {
        return !$this->reservations()
            ->when($ignorerReservationId, fn ($q) => $q->where('id', '!=', $ignorerReservationId))
            ->where('date_debut', '<=', $fin)
            ->where('date_fin', '>=', $debut)
            ->exists();
    }
}