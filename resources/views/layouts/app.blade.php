<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Administration</title>
<style>
 :root{--n:#0b3d2e;--o:#16a34a;--bg:#f3f5f9;--line:#e4e7ec;--mut:#667085}
 *{box-sizing:border-box}body{margin:0;font-family:"Segoe UI",system-ui,Arial,sans-serif;background:var(--bg);color:#1f2933}
 .side{position:fixed;top:0;bottom:0;left:0;width:224px;background:var(--n);padding:18px 12px;overflow:auto;z-index:40;transition:.2s}
 .logo{color:#fff;font-weight:800;font-size:19px;padding:4px 10px 16px}.logo b{color:var(--o)}
 .side a,.side .lo{display:flex;justify-content:space-between;align-items:center;color:#cbd5e1;text-decoration:none;padding:10px 12px;border-radius:8px;font:14px inherit;font-family:inherit;margin-bottom:2px;background:none;border:0;width:100%;cursor:pointer}
 .side a:hover,.side .lo:hover{background:#173b54;color:#fff}.side a.on{background:var(--o);color:#fff}
 .badge{background:#dc2626;color:#fff;border-radius:99px;padding:1px 8px;font-size:12px}
 .topb{display:none;align-items:center;gap:12px;background:var(--n);color:#fff;padding:10px 14px;position:sticky;top:0;z-index:30;font-weight:800}
 .topb button{background:none;border:0;color:#fff;font-size:26px;cursor:pointer;line-height:1}.ov{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:35}
 main{margin-left:224px;padding:26px;max-width:1240px}
 h1{margin:0;font-size:21px}.top{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:16px}
 .btn{display:inline-block;padding:8px 14px;background:var(--o);color:#fff;border:0;border-radius:8px;text-decoration:none;cursor:pointer;font:600 13px inherit;font-family:inherit}
 .btn-grey{background:#475467}.btn-danger{background:#dc2626}
 .card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:18px;margin-bottom:16px}
 table{width:100%;border-collapse:collapse;background:#fff;border:1px solid var(--line);border-radius:12px}
 th,td{padding:11px 12px;border-bottom:1px solid var(--line);text-align:left;font-size:13px}th{background:#f8fafc;color:var(--mut);font-size:12px;text-transform:uppercase}
 label{display:block;margin-top:12px;font-weight:700;font-size:13px}
 input[type=text],input[type=number],input[type=date],input[type=file],input[type=email],select,textarea{width:100%;padding:10px;margin-top:4px;border:1px solid #cbd5e1;border-radius:8px;font:14px inherit;font-family:inherit;background:#fff}
 .success{background:#dcfce7;color:#166534;padding:10px 14px;border-radius:8px;margin-bottom:14px}
 .errors{background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:8px;margin-bottom:14px}.errors ul{margin:0;padding-left:18px}
 .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:16px}
 .stat{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px}.stat small{color:var(--mut)}.stat b{display:block;font-size:22px;margin-top:4px}
 .st{padding:2px 10px;border-radius:99px;font-size:12px;font-weight:700}.st-a{background:#fef3c7;color:#92400e}.st-c{background:#dbeafe;color:#1e40af}.st-t{background:#dcfce7;color:#166534}
 .pl{overflow-x:auto;background:#fff;border:1px solid var(--line);border-radius:12px}
 .pr{display:grid;grid-template-columns:150px repeat(var(--n),34px);min-width:max-content;border-bottom:1px solid var(--line);align-items:center;min-height:46px}
 .pr.h{background:#f8fafc;font-size:12px;font-weight:700;min-height:38px}.pr>div{text-align:center}
 .pr .vl{text-align:left;padding:6px 12px;font-weight:600;position:sticky;left:0;background:#fff;z-index:2;font-size:14px}.pr.h .vl{background:#f8fafc}
 .pr .today{background:#dcfce7;color:var(--o)}
 .pr .rb{grid-row:1;background:var(--o);color:#fff;border-radius:6px;font-size:12px;padding:6px 8px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;margin:4px 1px;text-align:left;z-index:1}
 @media(max-width:860px){
  .side{transform:translateX(-100%)}.side.open{transform:none;box-shadow:0 0 40px rgba(0,0,0,.4)}.ov.open{display:block}
  .topb{display:flex}main{margin-left:0;padding:14px}.stats{grid-template-columns:1fr 1fr}
  table{display:block;overflow-x:auto;white-space:nowrap}h1{font-size:20px}}
 @media(max-width:480px){.stats{grid-template-columns:1fr}}
 /*VERT*/
 .side{background:linear-gradient(180deg,#0b3d2e,#072a20)}
 .side a.on{box-shadow:0 4px 12px rgba(22,163,74,.35)}
 .side a:hover,.side .lo:hover{background:#14573f}
 body{font-size:14px}.btn{transition:.15s;border-radius:10px}.btn:hover{filter:brightness(.93);transform:translateY(-1px)}
 .card,.stat,.kc{box-shadow:0 1px 3px rgba(16,24,40,.06);border-radius:14px}
 table{border-collapse:separate;border-spacing:0;border-radius:14px;overflow:hidden}
 tr:last-child td{border-bottom:0}tbody tr:hover td,tr:hover>td{background:#f6fbf7}
 input:focus,select:focus,textarea:focus{outline:2px solid #86efac;border-color:#16a34a}
 .success{background:#dcfce7}.st-c{background:#dcfce7;color:#166534}.st-t{background:#e5e7eb;color:#374151}
</style>
</head>
<body>
@php $nbD = \App\Models\Demande::where('statut', 'nouvelle')->count(); @endphp
<div class="topb"><button type="button" id="mb" aria-label="Menu"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z"/></svg></button> @if($lg2 = \App\Support\Logo::url())<img src="{{ $lg2 }}" alt="Logo" style="height:30px;background:#fff;border-radius:8px;padding:2px 8px">@else Location<span style="color:var(--o)">Auto</span>@endif</div>
<div class="ov" id="ov"></div>
<aside class="side" id="side">
 <div class="logo">@if($lg = \App\Support\Logo::url())<img src="{{ $lg }}" alt="Logo" style="max-width:100%;max-height:50px;display:block;background:#fff;border-radius:10px;padding:5px 10px">@else Location<b>Auto</b>@endif</div>
 <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Tableau de bord</a>
 <a href="{{ route('planning') }}" class="{{ request()->routeIs('planning') ? 'on' : '' }}">Planning</a>
 <a href="{{ route('reservations.index') }}" class="{{ request()->routeIs('reservations.*') ? 'on' : '' }}">R&eacute;servations</a>
 <a href="{{ route('voitures.index') }}" class="{{ request()->routeIs('voitures.*') ? 'on' : '' }}">Voitures</a>
 <a href="{{ route('clients.index') }}" class="{{ request()->routeIs('clients.*') ? 'on' : '' }}">Clients</a>
 <a href="{{ route('demandes.index') }}" class="{{ request()->routeIs('demandes.*') ? 'on' : '' }}">Demandes @if($nbD > 0)<span class="badge">{{ $nbD }}</span>@endif</a>
 <a href="{{ route('parametres') }}" class="{{ request()->routeIs('parametres*') ? 'on' : '' }}">Param&egrave;tres</a>
 <a href="{{ route('home') }}" target="_blank">Voir le site</a>
 <form action="{{ route('logout') }}" method="POST">@csrf<button class="lo">D&eacute;connexion</button></form>
</aside>
<main>
 @if(session('success'))<div class="success">{{ session('success') }}</div>@endif
 @if($errors->any())<div class="errors"><ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>@endif
 @yield('content')
</main>
<script>
 const sd = document.getElementById('side'), ov = document.getElementById('ov');
 const tg = () => { sd.classList.toggle('open'); ov.classList.toggle('open'); };
 document.getElementById('mb').addEventListener('click', tg); ov.addEventListener('click', tg);
</script>
</body>
</html>