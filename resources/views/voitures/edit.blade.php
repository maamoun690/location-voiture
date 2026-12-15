@extends('layouts.app')
@section('content')
<h1>Modifier la voiture</h1>
<div class="card">
 <form action="{{ route('voitures.update', $voiture) }}" method="POST" enctype="multipart/form-data">
  @csrf @method('PUT')
  @include('voitures._form')
 </form>
</div>
@endsection