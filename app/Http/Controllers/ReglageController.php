<?php

namespace App\Http\Controllers;

use App\Support\Param;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ReglageController extends Controller
{
    public function enregistrer(Request $request, string $onglet)
    {
        $tel = ['nullable', 'string', 'max:25', 'regex:/^[0-9+\s().-]{6,25}$/'];
        $msg = [
            'regex' => 'Format invalide.',
            'email' => "Adresse e-mail invalide.",
            'url' => "Lien invalide (il doit commencer par https://).",
            'max' => 'Texte trop long (:max caract\u{e8}res maximum).',
            'min' => 'Au moins :min caract\u{e8}res.',
            'required' => 'Ce champ est obligatoire.',
            'confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ];

        switch ($onglet) {
            case 'general':
                $d = $request->validate([
                    'nom' => 'nullable|string|max:60',
                    'telephone' => $tel,
                    'whatsapp' => $tel,
                    'email' => 'nullable|email|max:150',
                    'adresse' => 'nullable|string|max:200',
                    'horaires' => 'nullable|string|max:200',
                    'seo_titre' => 'nullable|string|max:120',
                    'seo_description' => 'nullable|string|max:200',
                ], $msg);
                Param::set($d);
                break;

            case 'apparence':
                $d = $request->validate([
                    'couleur' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                    'titre_banniere' => 'nullable|string|max:90',
                    'sous_titre' => 'nullable|string|max:200',
                ], $msg);
                if (! $request->boolean('personnaliser')) {
                    $d['couleur'] = null;
                }
                Param::set($d);
                break;

            case 'reservation':
                $jours = (array) $request->input('paliers_jours', []);
                $taux = (array) $request->input('paliers_taux', []);
                $p = [];
                $erreurs = [];
                foreach ($jours as $i => $j) {
                    $j = trim((string) $j);
                    $t = trim((string) ($taux[$i] ?? ''));
                    if ($j === '' && $t === '') {
                        continue;
                    }
                    if (! ctype_digit($j) || (int) $j < 1 || (int) $j > 365) {
                        $erreurs[] = "Le nombre de jours doit \u{ea}tre entre 1 et 365.";
                        continue;
                    }
                    if (! ctype_digit($t) || (int) $t < 1 || (int) $t > 90) {
                        $erreurs[] = "La remise doit \u{ea}tre entre 1 et 90 %.";
                        continue;
                    }
                    $p[(int) $j] = (int) $t;
                }
                if (! $erreurs && ! $p) {
                    $erreurs[] = "Gardez au moins un palier de remise.";
                }
                if ($erreurs) {
                    return back()->withInput()->withErrors(['paliers' => implode(' ', array_unique($erreurs))]);
                }
                krsort($p);
                Param::set(['paliers' => json_encode($p)]);
                break;

            case 'social':
                $d = $request->validate([
                    'facebook' => 'nullable|url|max:200',
                    'instagram' => 'nullable|url|max:200',
                    'tiktok' => 'nullable|url|max:200',
                ], $msg);
                Param::set($d);
                break;

            case 'compte':
                $u = $request->user();
                $d = $request->validate([
                    'name' => 'required|string|max:100',
                    'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($u->id)],
                    'password_actuel' => 'required|string',
                    'nouveau_mdp' => 'nullable|string|min:8|confirmed',
                ], $msg + ['unique' => "Cette adresse e-mail est d\u{e9}j\u{e0} utilis\u{e9}e."]);

                if (! Hash::check($d['password_actuel'], $u->password)) {
                    return back()->withInput()->withErrors(['password_actuel' => "Mot de passe actuel incorrect."]);
                }

                $u->name = $d['name'];
                $u->email = $d['email'];
                if (! empty($d['nouveau_mdp'])) {
                    $u->password = $d['nouveau_mdp'];
                }
                $u->save();
                break;

            default:
                abort(404);
        }

        return redirect()->route('parametres', ['onglet' => $onglet])->with('success', "Param\u{e8}tres enregistr\u{e9}s.");
    }
}