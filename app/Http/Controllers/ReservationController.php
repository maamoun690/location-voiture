<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Reservation;
use App\Models\Voiture;
use App\Support\Tarif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public const PALIERS = Tarif::PALIERS;

    public function index()
    {
        $reservations = Reservation::with(['voiture', 'client'])->latest()->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $voitures = Voiture::where('disponible', true)->orderBy('marque')->get();

        return view('reservations.create', compact('voitures'));
    }

    public function store(Request $request)
    {
        $request->merge(['cin' => strtoupper(preg_replace('/\s+/', '', (string) $request->input('cin')))]);

        $data = $request->validate([
            'voiture_id' => 'required|exists:voitures,id',
            'nom' => 'required|string|max:100',
            'telephone' => 'required|string|max:30',
            'cin' => ['required', 'string', 'min:5', 'max:20', 'regex:/^[A-Za-z0-9-]+$/'],
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $voiture = Voiture::findOrFail($data['voiture_id']);

        if (! $voiture->estLibre($data['date_debut'], $data['date_fin'])) {
            return back()->withInput()->withErrors(['voiture_id' => "Cette voiture est d\u{e9}j\u{e0} r\u{e9}serv\u{e9}e sur ces dates."]);
        }

        [$jours, $taux, $total] = Tarif::calculer($voiture->prix_par_jour, $data['date_debut'], $data['date_fin']);

        [$client, $ancien] = DB::transaction(function () use ($data, $taux, $total) {
            $client = Client::parCin($data['cin'])->first();
            $ancien = (bool) $client;

            if ($client) {
                $client->update(['telephone' => $data['telephone']]);
            } else {
                $client = Client::create([
                    'nom' => $data['nom'],
                    'telephone' => $data['telephone'],
                    'cin' => $data['cin'],
                ]);
            }

            Reservation::create([
                'voiture_id' => $data['voiture_id'],
                'client_id' => $client->id,
                'date_debut' => $data['date_debut'],
                'date_fin' => $data['date_fin'],
                'remise_pourcentage' => $taux,
                'prix_total' => $total,
            ]);

            return [$client, $ancien];
        });

        $n = $client->reservations()->count();
        $qui = $ancien
            ? " Ancien client : {$client->nom} ({$n}e r\u{e9}servation)."
            : " Nouveau client enregistr\u{e9} : {$client->nom}.";

        return redirect()->route('reservations.index')
            ->with('success', "R\u{e9}servation enregistr\u{e9}e ($jours jour(s))." . $this->messageRemise($taux) . $qui);
    }

    public function edit(Reservation $reservation)
    {
        $voitures = Voiture::where('disponible', true)
            ->orWhere('id', $reservation->voiture_id)
            ->orderBy('marque')
            ->get();
        $clients = Client::orderBy('nom')->get();

        return view('reservations.edit', compact('reservation', 'voitures', 'clients'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'voiture_id' => 'required|exists:voitures,id',
            'client_id' => 'required|exists:clients,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $voiture = Voiture::findOrFail($data['voiture_id']);

        if (! $voiture->estLibre($data['date_debut'], $data['date_fin'], $reservation->id)) {
            return back()->withInput()->withErrors(['voiture_id' => "Cette voiture est d\u{e9}j\u{e0} r\u{e9}serv\u{e9}e sur ces dates."]);
        }

        [$jours, $taux, $total] = Tarif::calculer($voiture->prix_par_jour, $data['date_debut'], $data['date_fin']);
        $data['remise_pourcentage'] = $taux;
        $data['prix_total'] = $total;

        $reservation->update($data);

        return redirect()->route('reservations.index')
            ->with('success', "R\u{e9}servation modifi\u{e9}e ($jours jour(s))." . $this->messageRemise($taux));
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', "R\u{e9}servation supprim\u{e9}e.");
    }

    private function messageRemise($taux): string
    {
        return $taux > 0 ? " Remise de {$taux}% appliqu\u{e9}e." : '';
    }
}