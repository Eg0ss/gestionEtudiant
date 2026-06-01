<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Ajouter une filiere</h2>
    <form action="{{ route('filieres.store') }}" method="POST" enctype="">
        @csrf
        @include('partials.filiere-form')
    </form>
</body>
</html>