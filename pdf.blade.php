<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de l'événement - {{ $event->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1, h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h1>{{ $event->title }}</h1>
    <p><strong>Date :</strong> {{ $event->date->format('d/m/Y') }}</p>
    <p><strong>Lieu :</strong> {{ $event->location }}</p>
    @if($event->description)
        <p><strong>Description :</strong> {{ $event->description }}</p>
    @endif
    <p><strong>Créé par :</strong> {{ $event->user->name }}</p>

    <h2>Liste des intervenants</h2>
    @if($event->speakers->count())
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Bio</th>
                    <th>Sujet</th>
                </tr>
            </thead>
            <tbody>
                @foreach($event->speakers as $speaker)
                    <tr>
                        <td>{{ $speaker->name }}</td>
                        <td>{{ $speaker->email }}</td>
                        <td>{{ $speaker->bio }}</td>
                        <td>{{ $speaker->pivot->topic ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucun intervenant pour cet événement.</p>
    @endif

    <h2>Liste des participants</h2>
    @if($event->participants->count())
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Date d'inscription</th>
                </tr>
            </thead>
            <tbody>
                @foreach($event->participants as $participant)
                    <tr>
                        <td>{{ $participant->last_name }}</td>
                        <td>{{ $participant->first_name }}</td>
                        <td>{{ $participant->email }}</td>
                        <td>{{ $participant->phone }}</td>
                        <td>{{ $participant->pivot->registered_at->format('d/m/Y') ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucun participant inscrit.</p>
    @endif

</body>
</html>
