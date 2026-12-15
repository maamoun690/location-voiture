@extends('layouts.app')
@section('content')
@php
 $mn = ['Janv','F&eacute;v','Mars','Avr','Mai','Juin','Juil','Ao&ucirc;t','Sept','Oct','Nov','D&eacute;c'];
 $maxR = max($revMois) ?: 1; $maxN = max($nbMois) ?: 1;
 $totF = max($flotte['louees'] + $flotte['dispo'] + $flotte['indispo'], 1);
 $seg = [['louees', '#14573f', 'Lou&eacute;es'], ['dispo', '#4ade80', 'Disponibles'], ['indispo', '#98a2b3', 'Indisponibles']];
 $off = 0;
 $dt = fn ($n) => number_format($n, 0, ',', ' ') . ' DT';
@endphp
<style>
 .kp{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:14px}
 .kc{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px}.kc small{color:var(--mut);font-weight:600}
 .kc b{display:block;font-size:22px;margin:4px 0 2px}.kc span{font-size:12px;color:var(--mut)}.up{color:#16a34a!important}.dn{color:#dc2626!important}
 .g2{display:grid;grid-template-columns:1.6fr 1fr;gap:14px;margin-bottom:14px}.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:14px}.g22{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px}
 .g2 .card,.g3 .card,.g22 .card{margin:0}.card h3{margin:0 0 12px;font-size:15px}
 .pb{height:9px;background:#eef2f6;border-radius:99px;overflow:hidden}.pb i{display:block;height:100%;background:var(--o);border-radius:99px}
 .row{display:flex;justify-content:space-between;gap:10px;font-size:14px;margin-bottom:4px}.it{margin-bottom:12px}
 .lg{display:flex;flex-direction:column;gap:8px;font-size:14px}.lg i{display:inline-block;width:12px;height:12px;border-radius:3px;margin-right:6px}
 .ag{list-style:none;margin:0;padding:0;font-size:14px}.ag li{padding:8px 0;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;gap:8px}.ag li:last-child{border:0}
 .mu{color:var(--mut);font-size:13px;margin:0}
 @media(max-width:1000px){.g2,.g3,.g22{grid-template-columns:1fr}}
</style>

<div class="top"><h1>Tableau de bord</h1>
 <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
  <form method="GET" action="{{ route('dashboard') }}"><select name="annee" onchange="this.form.submit()" style="width:auto;margin:0">@foreach($annees as $a)<option value="{{ $a }}" {{ $a == $annee ? 'selected' : '' }}>{{ $a }}</option>@endforeach</select></form>
  <a class="btn btn-grey" href="{{ route('planning') }}">Planning</a>
  <a class="btn" href="{{ route('reservations.create') }}">+ R&eacute;servation</a>
 </div></div>

<div class="kp">
 <div class="kc"><small>Revenu du mois</small><b>{{ $dt($revCourant) }}</b>
  @if($variation !== null)<span class="{{ $variation >= 0 ? 'up' : 'dn' }}">{{ $variation >= 0 ? '+' : '' }}{{ $variation }} % vs mois pr&eacute;c&eacute;dent</span>@else<span>Pas de mois pr&eacute;c&eacute;dent</span>@endif</div>
 <div class="kc"><small>Revenu {{ $annee }}</small><b>{{ $dt($revAnnee) }}</b><span>Total g&eacute;n&eacute;ral : {{ $dt($revTotal) }}</span></div>
 <div class="kc"><small>R&eacute;servations</small><b>{{ $nbRes }}</b><span>{{ $nbEnCours }} en cours &middot; {{ $nbAVenir }} &agrave; venir &middot; {{ $nbTerminees }} termin&eacute;es</span></div>
 <div class="kc"><small>Taux d'occupation (mois)</small><b>{{ $occupation }} %</b><div class="pb" style="margin-top:6px"><i style="width:{{ $occupation }}%"></i></div></div>
 <div class="kc"><small>Demandes en attente</small><b class="{{ $nbDemandes ? 'dn' : '' }}">{{ $nbDemandes }}</b><span><a href="{{ route('demandes.index') }}">Voir les demandes</a></span></div>
</div>
<div class="kp">
 <div class="kc"><small>Panier moyen</small><b>{{ $dt($panier) }}</b><span>par r&eacute;servation</span></div>
 <div class="kc"><small>Dur&eacute;e moyenne</small><b>{{ number_format($dureeMoy, 1, ',', ' ') }} j</b><span>par location</span></div>
 <div class="kc"><small>Remises accord&eacute;es</small><b>{{ $dt($remises) }}</b><span>au total</span></div>
 <div class="kc"><small>Clients</small><b>{{ $nbClients }}</b><span>{{ $nbNouveaux }} nouveau(x) ce mois &middot; {{ $nbFideles }} fid&egrave;le(s)</span></div>
</div>

<div class="g2">
 <div class="card"><h3>Revenus par mois ({{ $annee }})</h3>
  <svg viewBox="0 0 640 210" style="width:100%;height:auto" role="img" aria-label="Revenus par mois">
   @foreach($revMois as $i => $v)
    @php $h = round($v / $maxR * 150); $x = 18 + $i * 51; @endphp
    <rect x="{{ $x }}" y="{{ 168 - $h }}" width="36" height="{{ $h }}" rx="5" fill="#16a34a" opacity="{{ $v > 0 ? 1 : .15 }}"/>
    @if($v > 0)<text x="{{ $x + 18 }}" y="{{ 162 - $h }}" font-size="10" text-anchor="middle" fill="#475467">{{ number_format($v, 0, ',', ' ') }}</text>@endif
    <text x="{{ $x + 18 }}" y="190" font-size="12" text-anchor="middle" fill="#667085">{!! $mn[$i] !!}</text>
   @endforeach
  </svg>
  <p class="mu">Revenus compt&eacute;s &agrave; la date de d&eacute;but de la location.</p></div>
 <div class="card"><h3>&Eacute;tat de la flotte aujourd'hui</h3>
  <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap">
   <svg viewBox="0 0 42 42" width="150" height="150" aria-hidden="true">
    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#eef2f6" stroke-width="6"/>
    @foreach($seg as $s)
     @php $p = $flotte[$s[0]] / $totF * 100; @endphp
     @if($p > 0)<circle cx="21" cy="21" r="15.9155" fill="none" stroke="{{ $s[1] }}" stroke-width="6" stroke-dasharray="{{ $p }} {{ 100 - $p }}" stroke-dashoffset="{{ 25 - $off }}"/>@endif
     @php $off += $p; @endphp
    @endforeach
    <text x="21" y="23" text-anchor="middle" font-size="8" font-weight="700" fill="#1f2933">{{ $nbV }}</text>
   </svg>
   <div class="lg">@foreach($seg as $s)<div><i style="background:{{ $s[1] }}"></i>{!! $s[2] !!} : <strong>{{ $flotte[$s[0]] }}</strong></div>@endforeach</div>
  </div></div>
</div>

<div class="g22">
 <div class="card"><h3>R&eacute;servations par mois ({{ $annee }})</h3>
  <svg viewBox="0 0 640 170" style="width:100%;height:auto" role="img" aria-label="Reservations par mois">
   @foreach($nbMois as $i => $v)
    @php $h = round($v / $maxN * 110); $x = 18 + $i * 51; @endphp
    <rect x="{{ $x }}" y="{{ 128 - $h }}" width="36" height="{{ $h }}" rx="5" fill="#14573f" opacity="{{ $v > 0 ? 1 : .15 }}"/>
    @if($v > 0)<text x="{{ $x + 18 }}" y="{{ 122 - $h }}" font-size="11" text-anchor="middle" fill="#475467">{{ $v }}</text>@endif
    <text x="{{ $x + 18 }}" y="150" font-size="12" text-anchor="middle" fill="#667085">{!! $mn[$i] !!}</text>
   @endforeach
  </svg></div>
 <div class="card"><h3>Meilleurs clients</h3>
  <table><tr><th>Client</th><th>R&eacute;s.</th><th>D&eacute;pens&eacute;</th></tr>
  @forelse($topClients as $c)<tr><td>{{ $c['nom'] }}@if($c['nb'] > 1) <span class="st st-c">Fid&egrave;le</span>@endif</td><td>{{ $c['nb'] }}</td><td>{{ $dt($c['total']) }}</td></tr>
  @empty<tr><td colspan="3">Aucun client.</td></tr>@endforelse</table></div>
</div>

<div class="g22">
 <div class="card"><h3>Revenu par voiture</h3>
  @php $maxV = $parVoiture->max('revenu') ?: 1; @endphp
  @forelse($parVoiture as $v)
   <div class="it"><div class="row"><span>{{ $v['nom'] }}</span><strong>{{ $dt($v['revenu']) }} <small style="color:var(--mut);font-weight:400">({{ $v['nb'] }})</small></strong></div><div class="pb"><i style="width:{{ round($v['revenu'] / $maxV * 100) }}%"></i></div></div>
  @empty<p class="mu">Aucune voiture.</p>@endforelse</div>
 <div class="card"><h3>Occupation des voitures (mois en cours)</h3>
  @forelse($parVoiture as $v)
   <div class="it"><div class="row"><span>{{ $v['nom'] }}</span><strong>{{ $v['occ'] }} %</strong></div><div class="pb"><i style="width:{{ $v['occ'] }}%;background:#14573f"></i></div></div>
  @empty<p class="mu">Aucune voiture.</p>@endforelse</div>
</div>

<div class="g3">
 <div class="card"><h3>D&eacute;parts (7 jours)</h3><ul class="ag">
  @forelse($departs as $r)<li><span>{{ $r->voiture->marque }} {{ $r->voiture->modele }}<br><small class="mu">{{ $r->client->nom }}</small></span><strong>{{ $r->date_debut->format('d/m') }}</strong></li>
  @empty<li class="mu">Aucun d&eacute;part pr&eacute;vu.</li>@endforelse</ul></div>
 <div class="card"><h3>Retours (7 jours)</h3><ul class="ag">
  @forelse($retours as $r)<li><span>{{ $r->voiture->marque }} {{ $r->voiture->modele }}<br><small class="mu">{{ $r->client->nom }}</small></span><strong>{{ $r->date_fin->format('d/m') }}</strong></li>
  @empty<li class="mu">Aucun retour pr&eacute;vu.</li>@endforelse</ul></div>
 <div class="card"><h3>Demandes en attente</h3><ul class="ag">
  @forelse($demandes as $d)<li><span>{{ $d->nom }}<br><small class="mu">{{ $d->voiture->marque }} {{ $d->voiture->modele }} &middot; {{ $d->date_debut->format('d/m') }} - {{ $d->date_fin->format('d/m') }}</small></span></li>
  @empty<li class="mu">Aucune demande en attente.</li>@endforelse</ul>
  <p style="margin:12px 0 0"><a class="btn" href="{{ route('demandes.index') }}">Traiter les demandes</a></p></div>
</div>

<div class="top"><strong>Derni&egrave;res r&eacute;servations</strong><a class="btn btn-grey" href="{{ route('reservations.index') }}">Tout voir</a></div>
<table>
 <tr><th>Voiture</th><th>Client</th><th>Du</th><th>Au</th><th>Jours</th><th>Montant</th><th>Statut</th></tr>
 @forelse($dernieres as $r)
 @php [$cl, $lb] = $r->date_fin->lt($today) ? ['st-t', 'Termin&eacute;e'] : ($r->date_debut->gt($today) ? ['st-a', '&Agrave; venir'] : ['st-c', 'En cours']); @endphp
 <tr><td>{{ $r->voiture->marque }} {{ $r->voiture->modele }}</td><td>{{ $r->client->nom }}</td><td>{{ $r->date_debut->format('d/m/Y') }}</td><td>{{ $r->date_fin->format('d/m/Y') }}</td>
  <td>{{ $r->date_debut->diffInDays($r->date_fin) + 1 }}</td><td>{{ number_format($r->prix_total, 2) }} DT</td><td><span class="st {{ $cl }}">{!! $lb !!}</span></td></tr>
 @empty
 <tr><td colspan="7">Aucune r&eacute;servation.</td></tr>
 @endforelse
</table>
@endsection