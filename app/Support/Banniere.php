<?php

namespace App\Support;

class Banniere
{
    public static function chemin(): ?string
    {
        $fichiers = glob(public_path('images/banniere/banniere.*'));

        return $fichiers ? $fichiers[0] : null;
    }

    public static function url(): ?string
    {
        $c = self::chemin();

        return $c ? asset('images/banniere/' . basename($c)) . '?v=' . filemtime($c) : null;
    }

    public static function supprimer(): void
    {
        foreach (glob(public_path('images/banniere/banniere.*')) ?: [] as $f) {
            @unlink($f);
        }
    }
}