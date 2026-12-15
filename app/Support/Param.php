<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class Param
{
    private static ?array $cache = null;

    public static function tout(): array
    {
        if (self::$cache === null) {
            try {
                self::$cache = DB::table('parametres')->pluck('valeur', 'cle')->all();
            } catch (\Throwable $e) {
                self::$cache = [];
            }
        }

        return self::$cache;
    }

    public static function get(string $cle, $defaut = null)
    {
        $v = self::tout()[$cle] ?? null;

        return ($v === null || $v === '') ? $defaut : $v;
    }

    public static function set(array $valeurs): void
    {
        foreach ($valeurs as $cle => $valeur) {
            DB::table('parametres')->updateOrInsert(['cle' => $cle], ['valeur' => $valeur]);
        }
        self::$cache = null;
    }

    // [principale, plus fonce, fond sombre, fond tres sombre]
    public static function couleurs(): array
    {
        $h = (string) self::get('couleur', '#16a34a');
        if (! preg_match('/^#[0-9a-fA-F]{6}$/', $h)) {
            $h = '#16a34a';
        }

        return [$h, self::melanger($h, .82), self::melanger($h, .32), self::melanger($h, .2)];
    }

    private static function melanger(string $hex, float $f): string
    {
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');

        return sprintf('#%02x%02x%02x', round($r * $f), round($g * $f), round($b * $f));
    }
}