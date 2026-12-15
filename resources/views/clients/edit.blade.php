@extends('layouts.app')
@section('content')
<h1>Modifier le client</h1>
<div class="card">
 <form action="{{ route('clients.update', $client) }}" method="POST">
  @csrf @method('PUT')
  @include('clients._form')
 </form>
</div>
@endsection