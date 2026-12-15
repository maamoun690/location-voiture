@extends('layouts.app')
@section('content')
<div class="top"><h1>R&eacute;servations</h1><a class="btn" href="{{ route('reservations.create') }}">+ R&eacute;servation par t&eacute;l&eacute;phone</a></div>
<table>
 <tr><th>Voiture</th><th>Client</th><th>CIN</th><th>Du</th><th>Au</th><th>Remise</th><th>Prix total</th><th></th></tr>
 @forelse($reservations as $r)
 <tr>
  <td>{{ $r->voiture->marque }} {{ $r->voiture->modele }}</td>
  <td>{{ $r->client->nom }}<br><a href="tel:{{ preg_replace('/[^\d+]/', '', $r->client->telephone) }}">{{ $r->client->telephone }}</a></td>
  <td>{{ $r->client->cin ?: '-' }}</td>
  <td>{{ $r->date_debut->format('d/m/Y') }}</td>
  <td>{{ $r->date_fin->format('d/m/Y') }}</td>
  <td>{{ $r->remise_pourcentage > 0 ? '-' . rtrim(rtrim(number_format($r->remise_pourcentage, 2), '0'), '.') . ' %' : '-' }}</td>
  <td>{{ number_format($r->prix_total, 2) }} DT</td>
  <td style="white-space:nowrap">
   <a class="btn btn-grey" href="{{ route('reservations.edit', $r) }}">Modifier</a>
   <form action="{{ route('reservations.destroy', $r) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette r\u00e9servation ?')">@csrf @method('DELETE')<button class="btn btn-danger">Supprimer</button></form>
  </td>
 </tr>
 @empty
 <tr><td colspan="8">Aucune r&eacute;servation.</td></tr>
 @endforelse
</table>
@endsection