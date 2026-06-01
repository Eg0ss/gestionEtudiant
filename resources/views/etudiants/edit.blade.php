@extends('layouts.master')
@section('title')
Editer l'etudiant {{$etudiants->nom}}
@endsection
@section('content')
<form action="{{ url('etudiants/' . $etudiants->id) }}" method="POST" encrypte="multipart/form-data">
@csrf
@method('PATCH')
@include('partials.etudiant-form')
</form>
@endsection