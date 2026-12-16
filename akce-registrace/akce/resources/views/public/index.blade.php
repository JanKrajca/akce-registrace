@extends('layouts.app')

@section('content')
    <h1>Nadcházející akce</h1>

    <form method="get" class="filter">
        <label>Měsíc <input type="month" name="month" value="{{ $month }}"></label>
        <label>Místo
            <select name="location">
                <option value="">Všechna místa</option>
                @foreach ($locations as $item)
                    <option @selected($item === $location)>{{ $item }}</option>
                @endforeach
            </select>
        </label>
        <button>Filtrovat</button>
        <a href="{{ route('public.index') }}">Zrušit filtr</a>
    </form>

    <div class="grid">
        @forelse ($events as $event)
            <x-event-card :event="$event" />
        @empty
            <p>Žádná akce neodpovídá. Zkuste jiný měsíc nebo místo.</p>
        @endforelse
    </div>

    {{ $events->links('pagination::simple-default') }}
@endsection
