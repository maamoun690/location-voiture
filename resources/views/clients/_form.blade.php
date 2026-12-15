<label>Nom</label>
<input type="text" name="nom" value="{{ old('nom', $client->nom ?? '') }}">
<label>T&eacute;l&eacute;phone</label>
<input type="text" name="telephone" value="{{ old('telephone', $client->telephone ?? '') }}">
<label>CIN</label>
<input type="text" name="cin" value="{{ old('cin', $client->cin ?? '') }}">
<p><button class="btn">Enregistrer</button> <a class="btn btn-grey" href="{{ route('clients.index') }}">Annuler</a></p>