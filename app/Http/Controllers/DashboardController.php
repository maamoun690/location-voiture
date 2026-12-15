<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Demande;
use App\Models\Reservation;
use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->startOfDay();
        $annee = (int) $request->query('annee', $today->year);
        $debutMois = $today->copy()->startOfMonth();
        $finMois = $today->copy()->endOfMonth()->startOfDay();
        $debutPrec = $debutMois->copy()->subMonth();

        $reservations = Reservation::with(['voiture', 'client'])->get();
        $voitures = Voiture::all();
        $nbV = $voitures->count();

        $duree = fn ($r) => (int) $r->date_debut->copy()->startOfDay()->diffInDays($r->date_fin->copy()->startOfDay()) + 1;
        $joursDans = function ($r, $d1, $d2) {
            $s = $r->date_debut->gt($d1) ? $r->date_debut : $d1;
            $e = $r->date_fin->lt($d2) ? $r->date_fin : $d2;
            return $s->gt($e) ? 0 : (int) $s->copy()->startOfDay()->diffInDays($e->copy()->startOfDay()) + 1;
        };

        // Revenus et reservations par mois (comptes a la date de debut)
        $deAnnee = $reservations->filter(fn ($r) => $r->date_debut->year === $annee);
        $revMois = [];
        $nbMois = [];
        for ($m = 1; $m <= 12; $m++) {
            $g = $deAnnee->filter(fn ($r) => $r->date_debut->month === $m);
            $revMois[] = round((float) $g->sum('prix_total'), 2);
            $nbMois[] = $g->count();
        }

        $revCourant = (float) $reservations->filter(fn ($r) => $r->date_debut->format('Y-m') === $debutMois->format('Y-m'))->sum('prix_total');
        $revPrec = (float) $reservations->filter(fn ($r) => $r->date_debut->format('Y-m') === $debutPrec->format('Y-m'))->sum('prix_total');
        $variation = $revPrec > 0 ? (int) round(($revCourant - $revPrec) / $revPrec * 100) : null;

        // Statuts
        $enCours = $reservations->filter(fn ($r) => $r->date_debut->lte($today) && $r->date_fin->gte($today));
        $aVenir = $reservations->filter(fn ($r) => $r->date_debut->gt($today));
        $terminees = $reservations->filter(fn ($r) => $r->date_fin->lt($today));

        // Remises accordees, panier et duree moyens
        $remises = 0.0;
        foreach ($reservations as $r) {
            $t = (float) $r->remise_pourcentage;
            if ($t > 0 && $t < 100) {
                $remises += (float) $r->prix_total / (1 - $t / 100) - (float) $r->prix_total;
            }
        }
        $panier = $reservations->count() ? (float) $reservations->avg('prix_total') : 0;
        $dureeMoy = $reservations->count() ? $reservations->avg($duree) : 0;

        // Occupation du mois
        $joursLoues = $reservations->sum(fn ($r) => $joursDans($r, $debutMois, $finMois));
        $occupation = $nbV ? min(100, (int) round($joursLoues / ($nbV * $debutMois->daysInMonth) * 100)) : 0;

        // Flotte aujourd'hui
        $louees = $enCours->pluck('voiture_id')->unique();
        $flotte = [
            'louees' => $voitures->whereIn('id', $louees)->count(),
            'dispo' => $voitures->where('disponible', true)->whereNotIn('id', $louees)->count(),
            'indispo' => $voitures->where('disponible', false)->whereNotIn('id', $louees)->count(),
        ];

        // Par voiture
        $parVoiture = $voitures->map(function ($v) use ($reservations, $joursDans, $debutMois, $finMois) {
            $rs = $reservations->where('voiture_id', $v->id);
            $jm = $rs->sum(fn ($r) => $joursDans($r, $debutMois, $finMois));
            return [
                'nom' => $v->marque . ' ' . $v->modele,
                'nb' => $rs->count(),
                'revenu' => (float) $rs->sum('prix_total'),
                'occ' => min(100, (int) round($jm / $debutMois->daysInMonth * 100)),
            ];
        })->sortByDesc('revenu')->values();

        // Meilleurs clients
        $topClients = $reservations->groupBy('client_id')->map(fn ($g) => [
            'nom' => $g->first()->client->nom,
            'nb' => $g->count(),
            'total' => (float) $g->sum('prix_total'),
        ])->sortByDesc('total')->take(5)->values();

        // Agenda des 7 prochains jours
        $limite = $today->copy()->addDays(7);
        $departs = $reservations->filter(fn ($r) => $r->date_debut->between($today, $limite))->sortBy('date_debut')->values();
        $retours = $reservations->filter(fn ($r) => $r->date_fin->between($today, $limite))->sortBy('date_fin')->values();

        $annees = $reservations->map(fn ($r) => $r->date_debut->year)->push($today->year)->unique()->sortDesc()->values();

        return view('dashboard', [
            'annee' => $annee,
            'annees' => $annees,
            'revMois' => $revMois,
            'nbMois' => $nbMois,
            'revCourant' => $revCourant,
            'variation' => $variation,
            'revTotal' => (float) $reservations->sum('prix_total'),
            'revAnnee' => array_sum($revMois),
            'nbRes' => $reservations->count(),
            'nbEnCours' => $enCours->count(),
            'nbAVenir' => $aVenir->count(),
            'nbTerminees' => $terminees->count(),
            'remises' => $remises,
            'panier' => $panier,
            'dureeMoy' => $dureeMoy,
            'occupation' => $occupation,
            'flotte' => $flotte,
            'nbV' => $nbV,
            'parVoiture' => $parVoiture,
            'topClients' => $topClients,
            'departs' => $departs,
            'retours' => $retours,
            'nbClients' => Client::count(),
            'nbNouveaux' => Client::where('created_at', '>=', $debutMois)->count(),
            'nbFideles' => Client::has('reservations', '>=', 2)->count(),
            'nbDemandes' => Demande::where('statut', 'nouvelle')->count(),
            'demandes' => Demande::with('voiture')->where('statut', 'nouvelle')->latest()->take(5)->get(),
            'dernieres' => $reservations->sortByDesc('created_at')->take(6)->values(),
            'today' => $today,
        ]);
    }

    public function planning(Request $request)
    {
        $mois = preg_match('/^\d{4}-\d{2}$/', (string) $request->query('mois')) ? $request->query('mois') : now()->format('Y-m');
        try { $m = Carbon::parse($mois . '-01')->startOfMonth(); } catch (\Throwable $e) { $m = now()->startOfMonth(); }
        $fin = $m->copy()->endOfMonth();

        $voitures = Voiture::with(['reservations' => fn ($q) => $q->with('client')
            ->where('date_debut', '<=', $fin)->where('date_fin', '>=', $m)])
            ->orderBy('marque')->get();

        return view('planning', ['m' => $m, 'fin' => $fin, 'jours' => $m->daysInMonth, 'voitures' => $voitures]);
    }
}