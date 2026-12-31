<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ajouter une tache</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <a href="{{ route('tasks.index') }}">accueil</a>

    <h2>ajouter une tache</h2>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label for="title">titre</label><br>
        <input type="text" id="title" name="title" value="" maxlength="255" required>
        <br>

        <label for="description">description</label><br>
        <textarea id="description" name="description" rows="6" cols="50" required></textarea>
        <br>

        <button type="submit">enregistrer</button>
    </form>
</body>
</html>
