<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Demande;
use App\Models\Reservation;
use App\Support\Tarif;
use Illuminate\Support\Facades\DB;

class DemandeController extends Controller
{
    public function index()
    {
        $demandes = Demande::with('voiture')->latest()->get();
        $clients = $demandes->mapWithKeys(fn ($d) => [$d->id => $this->trouverClient($d)]);

        return view('demandes.index', compact('demandes', 'clients'));
    }

    public function confirmer(Demande $demande)
    {
        $voiture = $demande->voiture;
        $debut = $demande->date_debut->format('Y-m-d');
        $fin = $demande->date_fin->format('Y-m-d');

        if (! $voiture->estLibre($debut, $fin)) {
            return back()->withErrors(['demande' => "Cette voiture est d\u{e9}j\u{e0} r\u{e9}serv\u{e9}e sur ces dates."]);
        }

        [$jours, $taux, $total] = Tarif::calculer($voiture->prix_par_jour, $debut, $fin);

        [$client, $ancien] = DB::transaction(function () use ($demande, $voiture, $debut, $fin, $taux, $total) {
            $client = $this->trouverClient($demande);
            $ancien = (bool) $client;

            if ($client) {
                $client->update(['telephone' => $demande->telephone]);
            } else {
                $client = Client::create([
                    'nom' => $demande->nom,
                    'telephone' => $demande->telephone,
                    'cin' => $demande->cin ?: null,
                ]);
            }

            Reservation::create([
                'voiture_id' => $voiture->id,
                'client_id' => $client->id,
                'date_debut' => $debut,
                'date_fin' => $fin,
                'remise_pourcentage' => $taux,
                'prix_total' => $total,
            ]);

            $demande->delete();

            return [$client, $ancien];
        });

        $n = $client->reservations()->count();
        $msg = $ancien
            ? "R\u{e9}servation ajout\u{e9}e. Ancien client : {$client->nom} ({$n}e r\u{e9}servation)."
            : "R\u{e9}servation ajout\u{e9}e. Nouveau client enregistr\u{e9} : {$client->nom}.";

        return redirect()->route('reservations.index')->with('success', $msg);
    }

    public function destroy(Demande $demande)
    {
        $demande->delete();

        return back()->with('success', "Demande supprim\u{e9}e.");
    }

    // Client connu : par CIN s'il y en a un, sinon par numero de telephone
    private function trouverClient(Demande $d): ?Client
    {
        $q = Client::withCount('reservations');

        return $d->cin
            ? $q->parCin($d->cin)->first()
            : $q->parTelephone($d->telephone)->first();
    }
}