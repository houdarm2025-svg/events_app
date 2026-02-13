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
<h1>{{ isset($event) ? 'Modifier un événement' : 'Créer un événement' }}</h1>

<form action="{{ isset($event) ? route('events.update', $event) : route('events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($event))
        @method('PUT')
    @endif

    <div>
        <label for="title">Titre</label>
        <input type="text" name="title" id="title" value="{{ $event->title ?? old('title') }}" required>
        @error('title')<div style="color:red">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="description">Description</label>
        <textarea name="description" id="description">{{ $event->description ?? old('description') }}</textarea>
      
    </div>

    <div>
        <label for="date">Date</label>
        <input type="date" name="date" id="date" value="{{ $event->date ?? old('date') }}" required>
        @error('date')<div style="color:red">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="location">Lieu</label>
        <input type="text" name="location" id="location" value="{{ $event->location ?? old('location') }}" required>

    </div>

    <div>
        <label for="image">Image (optionnel)</label>
        <input type="file" name="image" id="image">
    </div>

    <div>
        <label for="speakers">Intervenants</label>
        <select name="speakers[]" id="speakers" multiple>
            @foreach($speakers as $speaker)
                <option value="{{ $speaker->id }}" 
                    @if(isset($event) && $event->speakers->contains($speaker->id)) selected @endif>
                    {{ $speaker->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit">{{ isset($event) ? 'Mettre à jour' : 'Créer' }}</button>
</form>

<a href="{{ route('events.index') }}">Retour à la liste</a>
@endsection

</body>
</html>