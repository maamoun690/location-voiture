<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class Tarif
{
    // Valeurs par defaut (utilisees tant que rien n'est enregistre dans les Parametres)
    public const PALIERS = [
        30 => 20,
        14 => 15,
        7  => 10,
    ];

    // Paliers actuels : [seuil en jours => pourcentage], du plus grand seuil au plus petit
    public static function paliers(): array
    {
        $raw = Param::get('paliers');
        $arr = $raw ? json_decode($raw, true) : null;

        if (! is_array($arr) || ! $arr) {
            return self::PALIERS;
        }

        $out = [];
        foreach ($arr as $jours => $taux) {
            $out[(int) $jours] = (int) $taux;
        }
        krsort($out);

        return $out;
    }

    // Retourne [nombre de jours, taux de remise, prix total apres remise]
    public static function calculer($prixParJour, string $debut, string $fin): array
    {
        $d = Carbon::parse($debut)->startOfDay();
        $f = Carbon::parse($fin)->startOfDay();
        $jours = (int) $d->diffInDays($f) + 1;

        $taux = 0;
        foreach (self::paliers() as $seuil => $t) {
            if ($jours >= $seuil) {
                $taux = $t;
                break;
            }
        }

        return [$jours, $taux, round($jours * $prixParJour * (1 - $taux / 100), 2)];
    }
}