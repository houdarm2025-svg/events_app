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
<h1>{{ $event->title }}</h1>

<p><strong>Date:</strong> {{ $event->date }}</p>
<p><strong>Lieu:</strong> {{ $event->location }}</p>
<p><strong>Description:</strong> {{ $event->description }}</p>
<p><strong>Créé par:</strong> {{ $event->user->name ?? 'N/A' }}</p>

<h2>Intervenants</h2>
<ul>
    @foreach($event->speakers as $speaker)
        <li>{{ $speaker->name }} ({{ $speaker->email }}) - {{ $speaker->pivot->topic ?? '' }}</li>
    @endforeach
</ul>

<h2>Participants</h2>
<ul>
    @foreach($event->participants as $p)
        <li>{{ $p->first_name }} {{ $p->last_name }} ({{ $p->email }})</li>
    @endforeach
</ul>

<a href="{{ route('events.pdf', $event) }}" target="_blank" style="margin-right:10px;">Générer PDF</a>
<a href="{{ route('events.export', $event) }}">Exporter les participants (Excel)</a>

<br><br>
<a href="{{ route('events.index') }}">Retour à la liste</a>
@endsection

</body>
</html>