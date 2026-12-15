@extends('layouts.app')
@section('content')
<div class="top"><h1>Clients</h1><a class="btn" href="{{ route('clients.create') }}">+ Ajouter</a></div>
<p style="color:#667085">Les clients sont enregistr&eacute;s automatiquement quand vous confirmez une demande. Un client est reconnu par son CIN.</p>
<table>
 <tr><th>Nom</th><th>T&eacute;l&eacute;phone</th><th>CIN</th><th>R&eacute;servations</th><th></th></tr>
 @forelse($clients as $c)
 <tr>
  <td>{{ $c->nom }}</td>
  <td>{{ $c->telephone }}</td>
  <td>{{ $c->cin }}</td>
  <td>{{ $c->reservations_count }}
   @if($c->reservations_count > 1)<span class="st st-c">Ancien client</span>
   @elseif($c->reservations_count === 1)<span class="st st-a">Nouveau</span>@endif</td>
  <td>
   <a class="btn btn-grey" href="{{ route('clients.edit', $c) }}">Modifier</a>
   <form action="{{ route('clients.destroy', $c) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer ce client ?')">@csrf @method('DELETE')<button class="btn btn-danger">Supprimer</button></form>
  </td>
 </tr>
 @empty
 <tr><td colspan="5">Aucun client.</td></tr>
 @endforelse
</table>
@endsection