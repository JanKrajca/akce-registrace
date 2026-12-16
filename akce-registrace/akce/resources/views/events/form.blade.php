@extends('layouts.app')
@section('title', $event->exists ? 'Úprava akce' : 'Nová akce')

@section('content')
    <h1>{{ $event->exists ? 'Úprava akce' : 'Nová akce' }}</h1>

    <form method="post" class="stack"
          action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}">
        @csrf
        @if ($event->exists)
            @method('PUT')
        @endif
        <label>Název <input name="title" value="{{ old('title', $event->title) }}" required></label>
        <label>Místo <input name="location" value="{{ old('location', $event->location) }}" required></label>
        <label>Začátek
            <input type="datetime-local" name="starts_at" required
                   value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}">
        </label>
        <label>Kapacita <input type="number" name="capacity" min="1" required value="{{ old('capacity', $event->capacity) }}"></label>
        {{-- Skryté pole zajistí odeslání 0, když checkbox není zaškrtnutý --}}
        <input type="hidden" name="published" value="0">
        <label><input type="checkbox" name="published" value="1" @checked(old('published', $event->published))> Publikovat</label>
        <button>Uložit akci</button>
    </form>
@endsection
