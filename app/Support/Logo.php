<?php

namespace App\Support;

class Logo
{
    public static function chemin(): ?string
    {
        $fichiers = glob(public_path('images/logo/logo.*'));

        return $fichiers ? $fichiers[0] : null;
    }

    public static function url(): ?string
    {
        $c = self::chemin();

        return $c ? asset('images/logo/' . basename($c)) . '?v=' . filemtime($c) : null;
    }

    public static function supprimer(): void
    {
        foreach (glob(public_path('images/logo/logo.*')) ?: [] as $f) {
            @unlink($f);
        }
    }
}