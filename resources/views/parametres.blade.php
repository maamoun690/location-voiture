@extends('layouts.app')
@section('content')
@php
 $o = in_array(request('onglet'), ['general', 'apparence', 'reservation', 'social', 'compte']) ? request('onglet') : 'general';
 $P = fn ($k) => old($k, \App\Support\Param::get($k, ''));
 $tabs = ['general' => 'G&eacute;n&eacute;ral', 'apparence' => 'Apparence', 'reservation' => 'R&eacute;servation et remises', 'social' => 'R&eacute;seaux sociaux', 'compte' => 'Mon compte'];
@endphp
<style>
 .sg{display:grid;grid-template-columns:220px 1fr;gap:18px;align-items:start}
 .sn{background:#fff;border:1px solid var(--line);border-radius:14px;padding:8px;position:sticky;top:14px}
 .sn a{display:block;padding:10px 12px;border-radius:9px;text-decoration:none;color:#344054;font-weight:600;font-size:13.5px;margin-bottom:2px}
 .sn a:hover{background:#f6fbf7}.sn a.on{background:var(--o);color:#fff}
 .sg h3{margin:0 0 4px;font-size:16px}.hint{color:#667085;font-size:13px;margin:0 0 6px}
 .g2f{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}
 .pal{display:grid;grid-template-columns:1fr 1fr;gap:8px 16px;max-width:420px}
 @media(max-width:860px){.sg{grid-template-columns:1fr}.sn{display:flex;overflow-x:auto;position:static;gap:4px}.sn a{white-space:nowrap;margin:0}.g2f{grid-template-columns:1fr}}
</style>
<div class="top"><h1>Param&egrave;tres</h1><a class="btn btn-grey" href="{{ route('home') }}" target="_blank">Voir le site</a></div>
<div class="sg">
 <nav class="sn">@foreach($tabs as $k => $l)<a href="{{ route('parametres', ['onglet' => $k]) }}" class="{{ $o === $k ? 'on' : '' }}">{!! $l !!}</a>@endforeach</nav>
 <div>

@if($o === 'general')
 <div class="card"><h3>Informations g&eacute;n&eacute;rales</h3><p class="hint">Affich&eacute;es sur le site public. Un champ vide garde la valeur par d&eacute;faut.</p>
  <form action="{{ route('parametres.enregistrer', 'general') }}" method="POST">@csrf
   <div class="g2f">
    <div><label>Nom du site</label><input type="text" name="nom" value="{{ $P('nom') }}" placeholder="LocationAuto"></div>
    <div><label>E-mail</label><input type="text" name="email" value="{{ $P('email') }}"></div>
    <div><label>T&eacute;l&eacute;phone</label><input type="text" name="telephone" value="{{ $P('telephone') }}" placeholder="Vide = num&eacute;ro d&eacute;fini dans le code"></div>
    <div><label>WhatsApp</label><input type="text" name="whatsapp" value="{{ $P('whatsapp') }}" placeholder="Vide = m&ecirc;me num&eacute;ro que le t&eacute;l&eacute;phone"></div>
   </div>
   <label>Adresse</label><input type="text" name="adresse" value="{{ $P('adresse') }}">
   <label>Horaires d'ouverture</label><input type="text" name="horaires" value="{{ $P('horaires') }}" placeholder="Tous les jours, 8h - 20h">
   <label>Titre du site (Google)</label><input type="text" name="seo_titre" value="{{ $P('seo_titre') }}">
   <label>Description du site (Google)</label><textarea name="seo_description" rows="2" maxlength="200">{{ $P('seo_description') }}</textarea>
   <p><button class="btn">Enregistrer</button></p>
  </form></div>
@endif

@if($o === 'apparence')
 <div class="card"><h3>Couleur et textes de la banni&egrave;re</h3>
  <form action="{{ route('parametres.enregistrer', 'apparence') }}" method="POST">@csrf
   <label style="font-weight:normal"><input type="checkbox" name="personnaliser" value="1" {{ \App\Support\Param::get('couleur') ? 'checked' : '' }}> Personnaliser la couleur principale du site</label>
   <input type="color" name="couleur" value="{{ old('couleur', \App\Support\Param::get('couleur', '#16a34a')) }}" style="width:80px;height:40px;padding:2px">
   <p class="hint">D&eacute;coch&eacute; : le vert par d&eacute;faut est utilis&eacute;.</p>
   <label>Titre de la banni&egrave;re</label><input type="text" name="titre_banniere" value="{{ $P('titre_banniere') }}" placeholder="Trouvez la voiture id&eacute;ale au meilleur prix">
   <label>Sous-titre</label><input type="text" name="sous_titre" value="{{ $P('sous_titre') }}">
   <p><button class="btn">Enregistrer</button></p>
  </form></div>

 <div class="card"><h3>Logo</h3><p class="hint">Affich&eacute; dans l'en-t&ecirc;te du site, le menu de l'admin et la page de connexion. jpg, png ou webp, 4 Mo maximum.</p>
  @if($logo)<div style="background:#f3f5f9;border-radius:12px;padding:14px;display:inline-block;margin-bottom:12px"><img src="{{ $logo }}" alt="Logo actuel" style="max-height:90px;max-width:100%;display:block"></div>
  @else<p style="background:#f0fdf4;padding:10px 14px;border-radius:8px">Aucun logo : le site affiche le nom en texte.</p>@endif
  <form action="{{ route('parametres.logo') }}" method="POST" enctype="multipart/form-data">@csrf
   <input type="file" name="logo" id="logoFile" accept="image/jpeg,image/png,image/webp" required>
   <label style="font-weight:normal"><input type="checkbox" id="logoTrim" checked> Rogner automatiquement les marges blanches (recommand&eacute;)</label>
   <div id="logoPrev" style="display:none;margin-top:12px"><div style="background:#fff;border:1px dashed #cbd5e1;border-radius:12px;padding:10px;display:inline-block"><img id="logoImg" alt="" style="max-height:90px;max-width:100%;display:block"></div></div>
   <p><button class="btn">Enregistrer le logo</button></p>
  </form>
  @if($logo)<form action="{{ route('parametres.logo.supprimer') }}" method="POST" onsubmit="return confirm('Supprimer le logo ?')">@csrf @method('DELETE')<button class="btn btn-danger">Supprimer le logo</button></form>@endif
 </div>

 <div class="card"><h3>Photo de la banni&egrave;re</h3><p class="hint">Grande photo en paysage (1600 &times; 800 ou plus), 6 Mo maximum.</p>
  @if($banniere)<img src="{{ $banniere }}" alt="Banni&egrave;re actuelle" style="width:100%;max-width:520px;border-radius:12px;display:block;margin-bottom:12px">
  @else<p style="background:#f0fdf4;padding:10px 14px;border-radius:8px">Aucune photo : le site utilise la photo de votre premi&egrave;re voiture, ou un fond de couleur.</p>@endif
  <form action="{{ route('parametres.banniere') }}" method="POST" enctype="multipart/form-data">@csrf
   <input type="file" name="banniere" accept="image/jpeg,image/png,image/webp" required>
   <p><button class="btn">Enregistrer la banni&egrave;re</button></p>
  </form>
  @if($banniere)<form action="{{ route('parametres.banniere.supprimer') }}" method="POST" onsubmit="return confirm('Supprimer la photo ?')">@csrf @method('DELETE')<button class="btn btn-danger">Supprimer la photo</button></form>@endif
 </div>
@endif

@if($o === 'reservation')
 @php $rows = collect(\App\Support\Tarif::paliers())->sortKeys()->map(fn ($t, $j) => [$j, $t])->values()->all(); @endphp
 <div class="card"><h3>Remises selon la dur&eacute;e</h3><p class="hint">&Agrave; partir de X jours de location, Y % de remise. Laissez une ligne vide pour ne pas l'utiliser. Appliqu&eacute; au site et &agrave; l'admin.</p>
  <form action="{{ route('parametres.enregistrer', 'reservation') }}" method="POST">@csrf
   <div class="pal"><strong>&Agrave; partir de (jours)</strong><strong>Remise (%)</strong>
    @for($i = 0; $i < 5; $i++)
     <input type="number" min="1" max="365" name="paliers_jours[]" value="{{ old('paliers_jours.' . $i, $rows[$i][0] ?? '') }}">
     <input type="number" min="1" max="90" name="paliers_taux[]" value="{{ old('paliers_taux.' . $i, $rows[$i][1] ?? '') }}">
    @endfor
   </div>
   <p><button class="btn">Enregistrer</button></p>
  </form>
  <p class="hint">Les r&eacute;servations d&eacute;j&agrave; cr&eacute;&eacute;es gardent leur prix. Une r&eacute;servation modifi&eacute;e est recalcul&eacute;e avec les nouveaux paliers.</p></div>
@endif

@if($o === 'social')
 <div class="card"><h3>R&eacute;seaux sociaux</h3><p class="hint">Liens complets (https://...). Ils apparaissent dans le pied de page du site.</p>
  <form action="{{ route('parametres.enregistrer', 'social') }}" method="POST">@csrf
   <label>Facebook</label><input type="text" name="facebook" value="{{ $P('facebook') }}" placeholder="https://facebook.com/...">
   <label>Instagram</label><input type="text" name="instagram" value="{{ $P('instagram') }}" placeholder="https://instagram.com/...">
   <label>TikTok</label><input type="text" name="tiktok" value="{{ $P('tiktok') }}" placeholder="https://tiktok.com/@...">
   <p><button class="btn">Enregistrer</button></p>
  </form></div>
@endif

@if($o === 'compte')
 <div class="card"><h3>Mon compte</h3><p class="hint">Pour modifier ces informations, saisissez votre mot de passe actuel.</p>
  <form action="{{ route('parametres.enregistrer', 'compte') }}" method="POST">@csrf
   <div class="g2f">
    <div><label>Nom</label><input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"></div>
    <div><label>E-mail</label><input type="text" name="email" value="{{ old('email', auth()->user()->email) }}"></div>
   </div>
   <label>Mot de passe actuel</label><input type="password" name="password_actuel" autocomplete="current-password">
   <div class="g2f">
    <div><label>Nouveau mot de passe (facultatif)</label><input type="password" name="nouveau_mdp" autocomplete="new-password"></div>
    <div><label>Confirmer le nouveau mot de passe</label><input type="password" name="nouveau_mdp_confirmation" autocomplete="new-password"></div>
   </div>
   <p><button class="btn">Enregistrer</button></p>
  </form></div>
@endif

 </div>
</div>

@if($o === 'apparence')
<script>
 const lf = document.getElementById('logoFile'), lt = document.getElementById('logoTrim'), lp = document.getElementById('logoPrev'), li = document.getElementById('logoImg');
 let original = null;
 function montrer(blob) { li.src = URL.createObjectURL(blob); lp.style.display = 'block'; }
 function traiter() {
  const f = original; if (!f) return;
  if (!lt.checked) { const dt = new DataTransfer(); dt.items.add(f); lf.files = dt.files; montrer(f); return; }
  const img = new Image();
  img.onload = () => {
   const w = img.naturalWidth, h = img.naturalHeight, c = document.createElement('canvas'); c.width = w; c.height = h;
   const g = c.getContext('2d', {willReadFrequently: true}); g.drawImage(img, 0, 0);
   const d = g.getImageData(0, 0, w, h).data; let x0 = w, y0 = h, x1 = -1, y1 = -1;
   for (let y = 0; y < h; y++) for (let x = 0; x < w; x++) { const i = (y * w + x) * 4; if (d[i + 3] > 20 && !(d[i] > 225 && d[i + 1] > 225 && d[i + 2] > 225)) { if (x < x0) x0 = x; if (x > x1) x1 = x; if (y < y0) y0 = y; if (y > y1) y1 = y; } }
   if (x1 < 0) { montrer(f); return; }
   const p = Math.round(Math.max(w, h) * 0.015); x0 = Math.max(0, x0 - p); y0 = Math.max(0, y0 - p); x1 = Math.min(w - 1, x1 + p); y1 = Math.min(h - 1, y1 + p);
   const o = document.createElement('canvas'); o.width = x1 - x0 + 1; o.height = y1 - y0 + 1; o.getContext('2d').drawImage(c, x0, y0, o.width, o.height, 0, 0, o.width, o.height);
   o.toBlob(b => { const nf = new File([b], 'logo.png', {type: 'image/png'}); const dt = new DataTransfer(); dt.items.add(nf); lf.files = dt.files; montrer(b); }, 'image/png');
  };
  img.src = URL.createObjectURL(f);
 }
 lf.addEventListener('change', () => { if (lf.files[0] && lf.files[0].name !== 'logo.png' || !original) original = lf.files[0] || null; traiter(); });
 lt.addEventListener('change', traiter);
</script>
@endif
@endsection