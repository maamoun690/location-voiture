@extends('layouts.app')
@section('content')
@php $noms = ['Janvier','F&eacute;vrier','Mars','Avril','Mai','Juin','Juillet','Ao&ucirc;t','Septembre','Octobre','Novembre','D&eacute;cembre']; $auj = now(); @endphp
<div class="top"><h1>Planning</h1>
 <div><a class="btn btn-grey" href="{{ route('planning', ['mois' => $m->copy()->subMonth()->format('Y-m')]) }}">&lsaquo;</a>
  <strong style="margin:0 10px">{!! $noms[$m->month - 1] !!} {{ $m->year }}</strong>
  <a class="btn btn-grey" href="{{ route('planning', ['mois' => $m->copy()->addMonth()->format('Y-m')]) }}">&rsaquo;</a>
  <a class="btn" href="{{ route('planning') }}">Aujourd'hui</a></div></div>
<div class="pl">
 <div class="pr h" style="--n:{{ $jours }}"><div class="vl">Voiture</div>
  @for($d = 1; $d <= $jours; $d++)<div class="{{ $auj->isSameMonth($m) && $auj->day == $d ? 'today' : '' }}">{{ $d }}</div>@endfor</div>
 @forelse($voitures as $v)
 <div class="pr" style="--n:{{ $jours }}"><div class="vl">{{ $v->marque }} {{ $v->modele }}</div>
  @foreach($v->reservations as $r)
   @php $s = $r->date_debut->lt($m) ? 1 : $r->date_debut->day; $e = $r->date_fin->gt($fin) ? $jours : $r->date_fin->day; @endphp
   <div class="rb" style="grid-column:{{ $s + 1 }}/{{ $e + 2 }}" title="{{ $r->client->nom }} : {{ $r->date_debut->format('d/m') }} - {{ $r->date_fin->format('d/m') }}">{{ $r->client->nom }}</div>
  @endforeach
 </div>
 @empty
 <div class="pr"><div class="vl">Aucune voiture.</div></div>
 @endforelse
</div>
<p style="color:var(--mut);font-size:13px">Chaque barre orange est une r&eacute;servation. Faites d&eacute;filer horizontalement sur t&eacute;l&eacute;phone.</p>
@endsection