<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @extends('layouts.app')

@section('content')
<div style="padding:20px; border:1px solid #ccc; margin-bottom:20px;">
    <h2>Liste des événements</h2>

    <form method="GET" action="{{ route('events.index') }}" style="margin-bottom:15px;">
        <input type="text" name="search" placeholder="Rechercher un événement..." value="{{ request('search') }}" style="padding:5px;">
        <button type="submit" style="padding:5px 10px; background:#007bff; color:white; border:none; border-radius:3px;">Rechercher</button>
    </form>

    <a href="{{ route('events.create') }}" style="padding:5px 10px; background:#28a745; color:white; border:none; border-radius:3px; text-decoration:none;">+ Ajouter un événement</a>

    <table style="width:100%; border-collapse:collapse; margin-top:10px;">
        <thead>
            <tr>
                <th style="border:1px solid #ccc; padding:5px;">Titre</th>
                <th style="border:1px solid #ccc; padding:5px;">Date</th>
                <th style="border:1px solid #ccc; padding:5px;">Lieu</th>
                <th style="border:1px solid #ccc; padding:5px;">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($events as $event)
            <tr>
                <td style="border:1px solid #ccc; padding:5px;">{{ $event->title }}</td>
                <td style="border:1px solid #ccc; padding:5px;">{{ $event->date->format('Y-m-d') }}</td>
                <td style="border:1px solid #ccc; padding:5px;">{{ $event->location }}</td>
                <td style="border:1px solid #ccc; padding:5px;">
                    <a href="{{ route('events.show', $event) }}" style="padding:3px 8px; background:#17a2b8; color:white; text-decoration:none; border-radius:3px;">Voir</a>

                    @if(auth()->user()->id === $event->user_id || auth()->user()->isAdmin())
                    <a href="{{ route('events.edit', $event) }}" style="padding:3px 8px; background:#007bff; color:white; text-decoration:none; border-radius:3px;">Modifier</a>

                    <form action="{{ route('events.destroy', $event) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="padding:3px 8px; background:#dc3545; color:white; border:none; border-radius:3px;" onclick="return confirm('Supprimer cet événement ?')">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $events->links() }}
</div>
@endsection

</body>
</html>