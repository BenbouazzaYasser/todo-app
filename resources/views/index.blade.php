<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>gestion des taches</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>gestion des taches</h1>
    <a href="{{ route('tasks.create') }}">ajouter une tache</a>

    <h2>liste des taches</h2>

    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>titre</th>
                <th>description</th>
                <th>statut</th>
                <th>actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->status === 'terminee' ? 'terminee' : 'en cours' }}</td>
                    <td><a href="{{ route('tasks.edit', $task) }}">modifier</a>
                    @if ($task->status !== 'terminee')
                        <a href="{{ route('tasks.terminer', $task) }}">terminer</a>
                    @else
                        <a class="disabled">terminer</a>
                    @endif
                    <a href="{{ route('tasks.confirm-delete', $task) }}">supprimer</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
