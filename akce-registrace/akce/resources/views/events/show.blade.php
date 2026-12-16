@extends('layouts.app')
@section('title', $event->title)

@section('content')
    <h1>{{ $event->title }}</h1>
    <p>{{ $event->location }}, {{ $event->starts_at->format('j. n. Y H:i') }}</p>
    <p>Kapacita {{ $event->capacity }}, zbývá {{ $event->remaining() }}. {{ $event->published ? 'Publikováno' : 'Nepublikováno' }}.</p>

    <p><a class="button" href="{{ route('events.edit', $event) }}">Upravit akci</a></p>
    <form method="post" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Smazat akci i registrace?')">
        @csrf
        @method('DELETE')
        <button>Smazat akci</button>
    </form>

    <h2>Registrace</h2>
    <ul>
        @forelse ($event->registrations as $registration)
            <li>{{ $registration->name }}, {{ $registration->email }}</li>
        @empty
            <li>Zatím nikdo.</li>
        @endforelse
    </ul>
@endsection
