@extends('layouts.master')
@section('title')
Editer le cours {{ $cours->nom }}
@endsection
@section('content')
<form action="{{ url('cours/' . $cours->id) }}" method="POST" encrypte="multipart/form-data">
    @csrf
    @method('PATCH')
    @include('partials.cours-form')
</form>
@endsection