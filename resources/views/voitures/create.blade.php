@extends('layouts.app')
@section('content')
<h1>Ajouter une voiture</h1>
<div class="card">
 <form action="{{ route('voitures.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  @include('voitures._form')
 </form>
</div>
@endsection