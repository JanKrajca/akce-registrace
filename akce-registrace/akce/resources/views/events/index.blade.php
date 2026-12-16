@extends('layouts.app')
@section('title', 'Správa akcí')

@section('content')
    <h1>Správa akcí</h1>
    <p><a class="button" href="{{ route('events.create') }}">Nová akce</a></p>

    <div class="scroll">
        <table>
            <tr><th>Název</th><th>Místo</th><th>Začátek</th><th>Obsazenost</th><th>Publikováno</th></tr>
            @foreach ($events as $event)
                <tr>
                    <td><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></td>
                    <td>{{ $event->location }}</td>
                    <td>{{ $event->starts_at->format('j. n. Y H:i') }}</td>
                    <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                    <td>{{ $event->published ? 'ano' : 'ne' }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    {{ $events->links('pagination::simple-default') }}
@endsection
