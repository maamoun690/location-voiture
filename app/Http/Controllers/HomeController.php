<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Reservation;
use App\Models\Voiture;
use App\Support\Tarif;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // CHANGEZ CE NUMERO (appel et WhatsApp)
    private const TELEPHONE = '+216 00 000 000';

    public function index()
    {
        return view('home', [
            'voitures' => Voiture::where('disponible', true)->orderBy('marque')->get(),
            'banniere' => \App\Support\Banniere::url(),
            'occupees' => $this->occupees(),
            'paliers' => Tarif::paliers(),
            'telephone' => \App\Support\Param::get('telephone', self::TELEPHONE),
            'whatsapp' => preg_replace('/\D/', '', \App\Support\Param::get('whatsapp', \App\Support\Param::get('telephone', self::TELEPHONE))),
        ]);
    }

    private function occupees(): array
    {
        return Reservation::where('date_fin', '>=', now()->toDateString())
            ->get(['voiture_id', 'date_debut', 'date_fin'])
            ->groupBy('voiture_id')
            ->map(fn ($rs) => $rs->map(fn ($r) => [$r->date_debut->format('Y-m-d'), $r->date_fin->format('Y-m-d')])->values())
            ->toArray();
    }

    public function reserver(Request $request)
    {
        // Champ piege pour les robots
        if ($request->filled('website')) {
            return redirect()->route('home');
        }

        $request->merge(['cin' => strtoupper(preg_replace('/\s+/', '', (string) $request->input('cin')))]);

        $data = $request->validate([
            'voiture_id' => 'required|exists:voitures,id',
            'nom' => 'required|string|max:100',
            'telephone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'cin' => ['required', 'string', 'min:5', 'max:20', 'regex:/^[A-Za-z0-9-]+$/'],
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'message' => 'nullable|string|max:500',
        ], [
            'required' => 'Ce champ est obligatoire.',
            'date' => 'Date invalide.',
            'exists' => 'Voiture introuvable.',
            'nom.required' => 'Veuillez indiquer votre nom.',
            'telephone.required' => "Veuillez indiquer votre num\u{e9}ro de t\u{e9}l\u{e9}phone.",
            'telephone.regex' => "Num\u{e9}ro de t\u{e9}l\u{e9}phone invalide.",
            'cin.required' => "Veuillez indiquer votre num\u{e9}ro de CIN.",
            'cin.min' => "Num\u{e9}ro de CIN trop court.",
            'cin.regex' => "Le CIN ne doit contenir que des chiffres et des lettres.",
            'date_debut.after_or_equal' => "La date de d\u{e9}but ne peut pas \u{ea}tre dans le pass\u{e9}.",
            'date_fin.after_or_equal' => "La date de fin doit \u{ea}tre apr\u{e8}s la date de d\u{e9}but.",
        ]);

        $voiture = Voiture::where('disponible', true)->find($data['voiture_id']);

        if (! $voiture) {
            return back()->withInput()->withErrors(['voiture_id' => "Cette voiture n'est plus disponible."]);
        }

        if (! $voiture->estLibre($data['date_debut'], $data['date_fin'])) {
            return back()->withInput()->withErrors([
                'date_debut' => "Cette voiture est d\u{e9}j\u{e0} r\u{e9}serv\u{e9}e sur ces dates. Choisissez d'autres dates ou appelez-nous.",
            ]);
        }

        Demande::create($data);

        return redirect()->route('home')->with(
            'demande_ok',
            "Merci {$data['nom']} ! Votre demande est envoy\u{e9}e. Nous vous rappelons rapidement pour confirmer."
        );
    }
}