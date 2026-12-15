@extends('layouts.app')
@section('content')
<h1>Ajouter un client</h1>
<div class="card">
 <form action="{{ route('clients.store') }}" method="POST">
  @csrf
  @include('clients._form')
 </form>
</div>
@endsection