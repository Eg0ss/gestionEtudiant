@extends('layouts.master')
@section('title', 'liste des cours')
@section('content')

<h2>Liste des cours</h2>
<a href="/cours/create">Ajouter un cours</a>
<table border="1" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 10px;">ID</th>
            <th style="padding: 10px;">Nom</th>
            <th style="padding: 10px;">Description</th>
            <th style="padding: 10px; text-align: center;">Actions</th>
        </tr>
        <tbody>
            @foreach($cours as $cours)
            <tr>
                <td style="padding: 10px; text-align: center;">{{ $cours->id }}</td>
                <td><strong>{{ $cours->nom }}</strong></td>
                <td>{{ $cours->description }}</td>
                <td>
                    <a href="{{ route('cours.edit', $cours->id) }}">Modifier</a>
                    <a href="">Supprimer</a>
                </td>
                @endforeach
            </tr>
        </tbody>
</table>
@endsection