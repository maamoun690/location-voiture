@extends('layouts.app')
@section('content')
<h1>Nouvelle r&eacute;servation</h1>
<div class="card">
 <form action="{{ route('reservations.store') }}" method="POST">
  @csrf
  <label>Voiture</label>
  <select name="voiture_id">
   <option value="">-- Choisir --</option>
   @foreach($voitures as $v)
    <option value="{{ $v->id }}" {{ old('voiture_id', request('voiture_id')) == $v->id ? 'selected' : '' }}>{{ $v->marque }} {{ $v->modele }} - {{ number_format($v->prix_par_jour, 2) }} DT/jour</option>
   @endforeach
  </select>

  <label for="cin">CIN du client</label>
  <input type="text" id="cin" name="cin" value="{{ old('cin') }}" maxlength="20" autocomplete="off" placeholder="Tapez le CIN : le client est reconnu automatiquement">
  <p id="cinInfo" style="margin:6px 0 0;font-size:14px;color:#475467"></p>

  <label for="nom">Nom du client</label>
  <input type="text" id="nom" name="nom" value="{{ old('nom') }}">
  <label for="telephone">T&eacute;l&eacute;phone</label>
  <input type="text" id="telephone" name="telephone" value="{{ old('telephone') }}">

  <label>Date de d&eacute;but</label>
  <input type="date" name="date_debut" min="{{ date('Y-m-d') }}" value="{{ old('date_debut', request('date_debut')) }}">
  <label>Date de fin</label>
  <input type="date" name="date_fin" min="{{ date('Y-m-d') }}" value="{{ old('date_fin', request('date_fin')) }}">
  <p style="color:#047857;margin-top:12px"><strong>Remises : @foreach(\App\Support\Tarif::paliers() as $j => $t){{ $loop->first ? '' : ', ' }}{{ $t }} % d&egrave;s {{ $j }} jours @endforeach</strong></p>
  <p><button class="btn">R&eacute;server</button> <a class="btn btn-grey" href="{{ route('reservations.index') }}">Annuler</a></p>
 </form>
</div>
<script>
 const cin = document.getElementById('cin'), nom = document.getElementById('nom'), tel = document.getElementById('telephone'), info = document.getElementById('cinInfo');
 let timer;
 function chercher() {
  const v = cin.value.replace(/\s+/g, '').toUpperCase();
  if (v.length < 5) { info.textContent = ''; return; }
  fetch(@json(route('clients.lookup')) + '?cin=' + encodeURIComponent(v), {headers: {'Accept': 'application/json'}})
   .then(r => r.json())
   .then(d => {
    if (d.found) {
     nom.value = d.nom; tel.value = d.telephone;
     info.innerHTML = '<span class="st st-c">Ancien client</span> ' + d.reservations + ' r\u00e9servation(s) d\u00e9j\u00e0 enregistr\u00e9e(s). Nom et t\u00e9l\u00e9phone remplis automatiquement.';
    } else {
     info.innerHTML = '<span class="st st-a">Nouveau client</span> Il sera enregistr\u00e9 automatiquement dans la liste des clients.';
    }
   })
   .catch(() => {});
 }
 cin.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(chercher, 400); });
 if (cin.value) chercher();
</script>
@endsection