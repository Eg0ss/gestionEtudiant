@extends('layouts.master')
@section('title', 'liste des étudiants')
@section('content')

<h1>Liste des Étudiants</h1>
<a href="/etudiants/create">Ajouter un étudiant</a>
<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 10px;">ID</th>
            <th style="padding: 10px;">Nom</th>
            <th style="padding: 10px;">Prenom</th>
            <th style="padding: 10px;">Mail</th>
            <th style="padding: 10px;">Téléphone</th>
            <th style="padding: 10px;">Date de naissance</th>
            <th style="padding: 10px;">Genre</th>
            <th style="padding: 10px;">Filière</th>
            <th style="padding: 10px">Details</th>
            <th style="padding: 10px; text-align: center;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($etudiants as $etudiant)
        <tr>
            <td style="padding: 10px; text-align: center;">{{ $etudiant->id }}</td>
            <td><strong>{{ $etudiant->nom }}</strong></td>
            <td>{{ $etudiant->prenom }}</td>
            <td>{{ $etudiant->email }}</td>
            <td>{{ $etudiant->telephone }}</td>
            <td>{{ $etudiant->date_naissance }}</td>
            <td>{{ $etudiant->genre }}</td>
            <td>{{$etudiant->filiere->nom}}</td>
            <td>{{$etudiant->detail}}</td>
            <td>
                <a href="{{ route('etudiants.edit', $etudiant->id) }}">Modifier</a>
                <a href="">Supprimer</a>
                
            </td>
            @endforeach
        </tr>
    </tbody>
</table>
@endsection
