@extends('layouts.master')
@section('title')
Editer l'article {{ $filiere->nom }}
@endsection
@section('content')
<form action="{{ url('filieres/' . $filiere->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    @include('partials.filiere-form')
</form>
@endsection