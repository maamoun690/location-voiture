<?php

namespace App\Http\Controllers;

use App\Support\Banniere;
use App\Support\Logo;
use Illuminate\Http\Request;

class ParametreController extends Controller
{
    public function index()
    {
        return view('parametres', ['banniere' => Banniere::url(), 'logo' => Logo::url()]);
    }

    public function banniere(Request $request)
    {
        $request->validate([
            'banniere' => 'required|image|mimes:jpg,jpeg,png,webp|max:6144',
        ], [
            'banniere.required' => "Choisissez une photo.",
            'banniere.image' => "Le fichier doit \u{ea}tre une image.",
            'banniere.mimes' => "Formats accept\u{e9}s : jpg, png, webp.",
            'banniere.max' => "La photo ne doit pas d\u{e9}passer 6 Mo.",
            'banniere.uploaded' => "La photo n'a pas pu \u{ea}tre envoy\u{e9}e (trop lourde ?).",
        ]);

        Banniere::supprimer();
        $f = $request->file('banniere');
        $f->move(public_path('images/banniere'), 'banniere.' . $f->extension());

        return back()->with('success', "Banni\u{e8}re mise \u{e0} jour.");
    }

    public function supprimer()
    {
        Banniere::supprimer();

        return back()->with('success', "Photo de la banni\u{e8}re supprim\u{e9}e.");
    }

    public function logo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'logo.required' => "Choisissez un fichier.",
            'logo.image' => "Le fichier doit \u{ea}tre une image.",
            'logo.mimes' => "Formats accept\u{e9}s : jpg, png, webp.",
            'logo.max' => "Le logo ne doit pas d\u{e9}passer 4 Mo.",
            'logo.uploaded' => "Le logo n'a pas pu \u{ea}tre envoy\u{e9}.",
        ]);

        Logo::supprimer();
        $f = $request->file('logo');
        $f->move(public_path('images/logo'), 'logo.' . $f->extension());

        return back()->with('success', "Logo mis \u{e0} jour.");
    }

    public function supprimerLogo()
    {
        Logo::supprimer();

        return back()->with('success', "Logo supprim\u{e9}.");
    }
}