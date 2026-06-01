<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Gestion Etudiants</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

</head>
<body>
    <nav>
        <a href="{{ route('filieres.index') }}">Filières</a>
        <a href="{{ route('etudiants.index') }}">Étudiants</a>
        <a href="{{ route('cours.index') }}">Cours</a>
    </nav>
    <main>
        @yield('content')
    </main>
</body>

</html>