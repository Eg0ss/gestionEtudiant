@extends('layouts.master')
@section('title', 'liste des filières')
@section('content')

<h1>Liste des Filières</h1>

<a href="/filieres/create">Ajouter une filière</a>
<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 10px;">ID</th>
            <th style="padding: 10px;">Filière</th>
            <th style="padding: 10px">Details</th>
            <th style="padding: 10px; text-align: center;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($filieres as $filiere)
        <tr>
            <td style="padding: 10px; text-align: center;">{{ $filiere->id }}</td>
            <td><strong>{{ $filiere->nom }}</strong></td>
            <td style="padding: 10px; text-align: center;">
                <a href="{{ route('filieres.show', $filiere->id) }}">Détails</a>
            </td>
            <td>
                <a href="{{ route('filieres.edit', $filiere->id) }}">Modifier</a>
                <a href="">Supprimer</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection