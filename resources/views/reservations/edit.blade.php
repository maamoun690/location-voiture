@extends('layouts.app')
@section('content')
<h1>Modifier la r&eacute;servation</h1>
<div class="card">
 <form action="{{ route('reservations.update', $reservation) }}" method="POST">
  @csrf @method('PUT')
  <label>Voiture</label>
  <select name="voiture_id">
   @foreach($voitures as $v)
    <option value="{{ $v->id }}" {{ old('voiture_id', $reservation->voiture_id) == $v->id ? 'selected' : '' }}>{{ $v->marque }} {{ $v->modele }} - {{ number_format($v->prix_par_jour, 2) }} DT/jour</option>
   @endforeach
  </select>
  <label>Client</label>
  <select name="client_id">
   @foreach($clients as $c)
    <option value="{{ $c->id }}" {{ old('client_id', $reservation->client_id) == $c->id ? 'selected' : '' }}>{{ $c->nom }} ({{ $c->cin }})</option>
   @endforeach
  </select>
  <label>Date de d&eacute;but</label>
  <input type="date" name="date_debut" value="{{ old('date_debut', $reservation->date_debut->format('Y-m-d')) }}">
  <label>Date de fin</label>
  <input type="date" name="date_fin" value="{{ old('date_fin', $reservation->date_fin->format('Y-m-d')) }}">
  <p style="color:#047857"><strong>Remises : 10 % d&egrave;s 7 jours, 15 % d&egrave;s 14 jours, 20 % d&egrave;s 30 jours.</strong></p>
  <p><button class="btn">Enregistrer</button> <a class="btn btn-grey" href="{{ route('reservations.index') }}">Annuler</a></p>
 </form>
</div>
@endsection