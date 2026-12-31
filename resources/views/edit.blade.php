<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>modifier une tache</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <a href="{{ route('tasks.index') }}">accueil</a>

    <h2>modifier une tache</h2>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">titre</label><br>
        <input type="text" id="title" name="title" value="{{ $task->title }}" maxlength="255" required>
        <br>

        <label for="description">description</label><br>
        <textarea id="description" name="description" rows="6" cols="50" required>{{ $task->description }}</textarea>
        <br>

        <button type="submit">enregistrer les modifications</button>
    </form>
</body>
</html>
