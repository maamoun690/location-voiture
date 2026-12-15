@extends('layouts.app')
@section('content')
<div class="top"><h1>Demandes de r&eacute;servation</h1></div>
<p style="color:#667085">Demandes envoy&eacute;es depuis le site, avec les informations saisies par le client. Un clic sur <strong>Ajouter la r&eacute;servation</strong> cr&eacute;e la r&eacute;servation, enregistre le client et retire la demande de cette liste.</p>
<table>
 <tr><th>Re&ccedil;ue le</th><th>Voiture</th><th>Client</th><th>CIN</th><th>Du</th><th>Au</th><th>Total estim&eacute;</th><th>Message</th><th></th></tr>
 @forelse($demandes as $d)
 @php
  $deb = $d->date_debut->format('Y-m-d'); $fin = $d->date_fin->format('Y-m-d');
  [$j, $t, $tot] = \App\Support\Tarif::calculer($d->voiture->prix_par_jour, $deb, $fin);
  $libre = $d->voiture->estLibre($deb, $fin);
  $cl = $clients->get($d->id);
 @endphp
 <tr>
  <td>{{ $d->created_at->format('d/m/Y H:i') }}</td>
  <td>{{ $d->voiture->marque }} {{ $d->voiture->modele }}</td>
  <td>{{ $d->nom }}<br><a href="tel:{{ preg_replace('/[^\d+]/', '', $d->telephone) }}">{{ $d->telephone }}</a></td>
  <td>{{ $d->cin ?: 'Non fourni' }}<br>
   @if($cl)<span class="st st-c">Ancien client &middot; {{ $cl->reservations_count }} r&eacute;servation(s)</span>
   @else<span class="st st-a">Nouveau client</span>@endif</td>
  <td>{{ $d->date_debut->format('d/m/Y') }}</td>
  <td>{{ $d->date_fin->format('d/m/Y') }}</td>
  <td>{{ number_format($tot, 2) }} DT<br><small>{{ $j }} jour(s){{ $t ? ' - ' . $t . ' %' : '' }}</small></td>
  <td>{{ $d->message ?: '-' }}</td>
  <td style="white-space:nowrap">
   @if($libre)
    <form action="{{ route('demandes.confirmer', $d) }}" method="POST" style="display:inline">@csrf<button class="btn">Ajouter la r&eacute;servation</button></form>
   @else
    <span style="color:#b91c1c;font-size:13px">Dates d&eacute;j&agrave; r&eacute;serv&eacute;es</span>
   @endif
   <form action="{{ route('demandes.destroy', $d) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette demande ?')">@csrf @method('DELETE')<button class="btn btn-danger">Supprimer</button></form>
  </td>
 </tr>
 @empty
 <tr><td colspan="9">Aucune demande pour le moment.</td></tr>
 @endforelse
</table>
@endsection