<style>.fg2{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}.sec{margin:24px 0 2px;font-size:17px;border-top:1px solid #e4e7ec;padding-top:14px}@media(max-width:640px){.fg2{grid-template-columns:1fr}}</style>
@php $g = fn ($k, $d = '') => old($k, isset($voiture) ? ($voiture->{$k} ?? $d) : $d); @endphp
<div class="fg2">
 <div><label>Marque</label><input type="text" name="marque" value="{{ $g('marque') }}"></div>
 <div><label>Mod&egrave;le</label><input type="text" name="modele" value="{{ $g('modele') }}"></div>
 <div><label>Immatriculation</label><input type="text" name="immatriculation" value="{{ $g('immatriculation') }}"></div>
 <div><label>Prix par jour (DT)</label><input type="number" step="0.01" min="0" name="prix_par_jour" value="{{ $g('prix_par_jour') }}"></div>
</div>

<h3 class="sec">Fiche technique (affich&eacute;e sur le site)</h3>
<datalist id="dl-carb"><option value="Essence"><option value="Diesel"><option value="Hybride"><option value="Electrique"></datalist>
<datalist id="dl-boite"><option value="Manuelle"><option value="Automatique"></datalist>
<div class="fg2">
 <div><label>Ann&eacute;e</label><input type="number" name="annee" min="1990" max="2100" value="{{ $g('annee') }}"></div>
 <div><label>Carburant</label><input type="text" name="carburant" list="dl-carb" value="{{ $g('carburant') }}"></div>
 <div><label>Bo&icirc;te de vitesses</label><input type="text" name="boite" list="dl-boite" value="{{ $g('boite') }}"></div>
 <div><label>Couleur</label><input type="text" name="couleur" value="{{ $g('couleur') }}"></div>
 <div><label>Places</label><input type="number" name="places" min="1" max="20" value="{{ $g('places') }}"></div>
 <div><label>Portes</label><input type="number" name="portes" min="1" max="8" value="{{ $g('portes') }}"></div>
 <div><label>Valises (bagages)</label><input type="number" name="bagages" min="0" max="20" value="{{ $g('bagages') }}"></div>
 <div><label>Puissance (ex : 90 ch)</label><input type="text" name="puissance" value="{{ $g('puissance') }}"></div>
</div>
<label><input type="checkbox" name="climatisation" value="1" {{ old('climatisation', isset($voiture) ? ($voiture->climatisation ?? true) : true) ? 'checked' : '' }}> Climatisation</label>

<h3 class="sec">&Eacute;tat et conditions</h3>
<div class="fg2">
 <div><label>&Eacute;tat g&eacute;n&eacute;ral</label>
  <select name="etat"><option value="">Non renseign&eacute;</option>
   @foreach(['excellent' => 'Excellent', 'tres_bon' => 'Tr&egrave;s bon', 'bon' => 'Bon', 'correct' => 'Correct'] as $k => $l)
    <option value="{{ $k }}" {{ $g('etat') === $k ? 'selected' : '' }}>{!! $l !!}</option>
   @endforeach
  </select></div>
 <div><label>Kilom&eacute;trage actuel (km)</label><input type="number" name="kilometrage" min="0" value="{{ $g('kilometrage') }}"></div>
 <div><label>Dernier entretien</label><input type="date" name="dernier_entretien" value="{{ old('dernier_entretien', isset($voiture) && $voiture->dernier_entretien ? $voiture->dernier_entretien->format('Y-m-d') : '') }}"></div>
 <div><label>Km inclus (ex : 250 km/jour ou Illimit&eacute;)</label><input type="text" name="km_inclus" value="{{ $g('km_inclus') }}"></div>
 <div><label>Caution (DT)</label><input type="number" step="1" min="0" name="caution" value="{{ $g('caution') }}"></div>
</div>
<label>&Eacute;quipements (s&eacute;par&eacute;s par des virgules)</label>
<input type="text" name="options" placeholder="GPS, Bluetooth, Cam&eacute;ra de recul, Si&egrave;ge b&eacute;b&eacute;" value="{{ $g('options') }}">
<label>Description</label>
<textarea name="description" rows="3" maxlength="1000">{{ $g('description') }}</textarea>

<h3 class="sec">Photo</h3>
@if(isset($voiture) && $voiture->photo_url)
 <p><img src="{{ $voiture->photo_url }}" alt="" style="max-width:240px;border-radius:6px"></p>
 <label style="font-weight:normal"><input type="checkbox" name="supprimer_photo" value="1"> Supprimer la photo actuelle</label>
 <p style="margin:6px 0 0;color:#6b7280;font-size:13px">Pour la remplacer, choisissez un nouveau fichier :</p>
@endif
<input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
<label><input type="checkbox" name="disponible" value="1" {{ old('disponible', $voiture->disponible ?? true) ? 'checked' : '' }}> Disponible (visible sur le site)</label>
<p><button class="btn">Enregistrer</button> <a class="btn btn-grey" href="{{ route('voitures.index') }}">Annuler</a></p>