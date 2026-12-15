@extends('layouts.app')
@section('content')
<div class="top"><h1>Voitures</h1><a class="btn" href="{{ route('voitures.create') }}">+ Ajouter</a></div>
<table>
 <tr><th>Photo</th><th>Marque</th><th>Mod&egrave;le</th><th>Immatriculation</th><th>Prix / jour</th><th>Disponible</th><th></th></tr>
 @forelse($voitures as $v)
 <tr>
  <td>
   @if($v->photo_url)
    <img src="{{ $v->photo_url }}" alt="" style="width:84px;height:54px;object-fit:cover;border-radius:4px">
   @else
    -
   @endif
  </td>
  <td>{{ $v->marque }}</td>
  <td>{{ $v->modele }}</td>
  <td>{{ $v->immatriculation }}</td>
  <td>{{ number_format($v->prix_par_jour, 2) }} DT</td>
  <td>{{ $v->disponible ? 'Oui' : 'Non' }}</td>
  <td>
   <a class="btn btn-grey" href="{{ route('voitures.edit', $v) }}">Modifier</a>
   <form action="{{ route('voitures.destroy', $v) }}" method="POST" style="display:inline" onsubmit="return confirm('Supprimer cette voiture ?')">
    @csrf @method('DELETE')
    <button class="btn btn-danger">Supprimer</button>
   </form>
  </td>
 </tr>
 @empty
 <tr><td colspan="7">Aucune voiture.</td></tr>
 @endforelse
</table>
@endsection